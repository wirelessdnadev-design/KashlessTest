<?php

namespace App\Livewire\Trainings;

use App\Http\Requests\UpdateTrainingRequest;
use App\Traits\ValidatesFieldAvailability;
use Illuminate\Support\Carbon;
use Livewire\Component;
use App\Models\Training;
use App\Models\Group;
use App\Models\PlayingField;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar un entrenamiento.
 * Permite actualizar grupo, fecha, horarios, cancha y estado.
 * @package App\Livewire\Trainings
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-10
 */
class Edit extends Component
{
    use ValidatesFieldAvailability;

    public $trainingId;
    public $group_id;
    public $training_date;
    public $start_time;
    public $end_time;
    public $playing_field_id;
    public $status;

    public $groups = [];
    public $playingFields = [];
    public $availableTimeSlots = [];
    public $showAvailability = false;

    public $availableStatuses = [
        'PROGRAMADO' => 'Programado',
        'COMPLETADO' => 'Completado',
        'CANCELADO' => 'Cancelado'
    ];

    // Propiedades del modal de disponibilidad
    public $showAvailabilityModal = false;
    public $availabilityFilter = 'all';
    public $timeInterval = 60;

    public function mount($training)
    {
        $trainingModel = Training::findOrFail($training);
        $this->authorize('update', $trainingModel);

        $this->trainingId = $trainingModel->id;
        $this->group_id = $trainingModel->group_id;
        $this->training_date = $trainingModel->training_date->format('Y-m-d');
        $this->start_time = Carbon::parse($trainingModel->start_time)->format('H:i');
        $this->end_time = Carbon::parse($trainingModel->end_time)->format('H:i');
        $this->playing_field_id = $trainingModel->playing_field_id;
        $this->status = $trainingModel->status;

        $this->groups = Group::with('category')
            ->whereHas('category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->where(function ($q) {
                $q->where('is_active', true)
                    ->orWhere('id', $this->group_id);
            })
            ->orderBy('name')
            ->get();

        $this->loadPlayingFields();
    }

    /**
     * Cargar canchas según el grupo seleccionado
     */
    public function updatedGroupId()
    {
        $this->playing_field_id = null;
        $this->resetAvailability();
        $this->loadPlayingFields();
    }

    /**
     * Cargar canchas filtradas por unidad de negocio del grupo
     */
    private function loadPlayingFields()
    {
        $group = Group::with('category')->find($this->group_id);

        if (!$group || !$group->category) {
            $this->playingFields = collect();
            return;
        }

        $businessUnitId = $group->category->business_unit_id;

        $this->playingFields = PlayingField::forUserComplexRelated()
            ->forBusinessUnit($businessUnitId)
            ->where(function ($q) {
                $q->where('is_active', true)
                    ->orWhere('id', $this->playing_field_id);
            })
            ->orderBy('name')
            ->get();
    }

    /**
     * Resetear información de disponibilidad
     */
    private function resetAvailability()
    {
        $this->availableTimeSlots = [];
        $this->showAvailability = false;
        $this->start_time = null;
        $this->end_time = null;
    }

    /**
     * Abrir modal de disponibilidad
     */
    public function openAvailabilityModal()
    {
        if (!$this->playing_field_id || !$this->training_date) {
            session()->flash('error', 'Selecciona una cancha y fecha primero');
            return;
        }

        $this->loadAvailableSlots();
        $this->showAvailabilityModal = true;
    }

    /**
     * Cerrar modal
     */
    public function closeAvailabilityModal()
    {
        $this->showAvailabilityModal = false;
    }

    /**
     * Seleccionar un slot de tiempo disponible
     */
    public function selectTimeSlot($startTime, $endTime)
    {
        $this->start_time = $startTime;
        $this->end_time = $endTime;
        $this->showAvailabilityModal = false;
    }

    public function updatedPlayingFieldId()
    {
        $this->start_time = null;
        $this->end_time = null;
        $this->resetAvailability();
        $this->loadPlayingFields();
    }

    public function updatedTrainingDate()
    {
        $this->start_time = null;
        $this->end_time = null;
        $this->resetAvailability();
    }

    /**
     * Cambiar filtro de disponibilidad
     */
    public function setAvailabilityFilter($filter)
    {
        $this->availabilityFilter = $filter;
    }

    /**
     * Cuando cambia el intervalo, recargar slots
     */
    public function updatedTimeInterval()
    {
        if ($this->showAvailabilityModal) {
            $this->loadAvailableSlots();
        }
    }

    /**
     * Cargar horarios disponibles para la cancha y fecha seleccionada
     */
    public function loadAvailableSlots()
    {
        if (!$this->playing_field_id || !$this->training_date) {
            $this->resetAvailability();
            return;
        }

        $slots = $this->getAvailableTimeSlots(
            $this->playing_field_id,
            $this->training_date,
            $this->timeInterval,
            $this->trainingId,
            'training'
        );

        $this->availableTimeSlots = $slots;
        $this->showAvailability = true;
    }

    public function rules()
    {
        $request = new UpdateTrainingRequest();
        $request->trainingId = $this->trainingId;
        $request->group_id = $this->group_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateTrainingRequest())->messages();
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $training = Training::findOrFail($this->trainingId);
                $before = $training->toArray();

                $training->update([
                    ...$this->only([
                        'group_id',
                        'training_date',
                        'start_time',
                        'end_time',
                        'playing_field_id',
                        'status'
                    ]),
                    'updated_by' => auth()->id(),
                ]);

                $after = $training->fresh()->toArray();
                $training->audit('trainings.update', $before, $after, true);
                session()->flash('success', 'Entrenamiento actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->trainingId)) {
                $training = Training::find($this->trainingId);
                if ($training)
                    $training->audit('trainings.update', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al actualizar el entrenamiento.');
        }

        return redirect()->route('trainings.index');
    }

    public function render()
    {
        return view('livewire.trainings.edit')->layout('layouts.app');
    }
}

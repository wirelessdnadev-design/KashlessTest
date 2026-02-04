<?php

namespace App\Livewire\Trainings;

use Livewire\Component;
use App\Models\Training;
use App\Models\Group;
use App\Models\PlayingField;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTrainingRequest;
use Illuminate\Support\Facades\DB;
use App\Traits\ValidatesFieldAvailability;

class Create extends Component
{
    use ValidatesFieldAvailability;

    public $group_id;
    public $training_date;
    public $start_time;
    public $end_time;
    public $playing_field_id;
    public $status = 'PROGRAMADO';

    public $groups = [];
    public $playingFields = [];
    public $availableTimeSlots = [];
    public $showAvailability = false;

    public $availableStatuses = [
        'PROGRAMADO' => 'Programado',
        'COMPLETADO' => 'Completado',
        'CANCELADO' => 'Cancelado'
    ];

    public function mount()
    {
        $this->authorize('create', Training::class);

        $this->groups = Group::with('category')
            ->whereHas('category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->where('is_active', true)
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
            ->where('is_active', true)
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

    public function rules()
    {
        $request = new StoreTrainingRequest();
        $request->group_id = $this->group_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreTrainingRequest())->messages();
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

    public $showAvailabilityModal = false;
    public $availabilityFilter = 'all';
    public $timeInterval = 60;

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
            $this->timeInterval
        );

        $this->availableTimeSlots = $slots;
        $this->showAvailability = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $training = Training::create([
                    ...$this->only([
                        'group_id',
                        'training_date',
                        'start_time',
                        'end_time',
                        'playing_field_id',
                        'status'
                    ]),
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $training->audit('trainings.create', null, $training->toArray(), true);
                session()->flash('success', 'Entrenamiento creado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($training))
                $training->audit('trainings.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear el entrenamiento.');
        }

        return redirect()->route('trainings.index');
    }

    public function render()
    {
        return view('livewire.trainings.create')->layout('layouts.app');
    }
}

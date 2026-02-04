<?php

namespace App\Livewire\Groups;

use App\Http\Requests\UpdateGroupRequest;
use Illuminate\Support\Carbon;
use Livewire\Component;
use App\Models\Group;
use App\Models\SportsCategory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar un grupo.
 * Permite actualizar nombre, categoría, entrenador, capacidad, días de entrenamiento, horarios y estado.
 * @package App\Livewire\Groups
 * @author Ian Labrada
 * @version 1.0.0
 */
class Edit extends Component
{
    public $groupId;
    public $name = '';
    public $category_id;
    public $coach_id;
    public $max_capacity;
    public $training_days = [];
    public $start_time;
    public $end_time;
    public $is_active = true;
    public $sportsCategories = [];
    public $coaches = [];
    public $originally_active;

    public $availableDays = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
        'Sábado',
        'Domingo'
    ];

    public function mount($group)
    {
        $groupModel              = Group::findOrFail($group);
        $this->authorize('update', $groupModel);
        $this->groupId           = $groupModel->id;
        $this->name              = $groupModel->name;
        $this->category_id       = $groupModel->category_id;
        $this->coach_id          = $groupModel->coach_id;
        $this->max_capacity      = $groupModel->max_capacity;
        $this->training_days     = $groupModel->training_days ?? [];
        $this->start_time        = $groupModel->start_time ? Carbon::parse($groupModel->start_time)->format('H:i') : null;
        $this->end_time          = $groupModel->end_time   ? Carbon::parse($groupModel->end_time)->format('H:i')   : null;
        $this->is_active         = $groupModel->is_active;
        $this->originally_active = $this->is_active;

        $this->sportsCategories  = SportsCategory::forUserComplexRelated()->where('is_active', true)
            ->orWhere('id', $this->category_id)->orderBy('name')->get();

        $this->coaches = User::with('userProfile')
            ->where(function($q) {
                $q->where('id', $this->coach_id)
                ->orWhereHas('userProfile', function ($sub) {
                    $sub->where('is_active', true);
                });
            })->applyScope()->get();

    }

    public function toggleActive()
    {
        if (!$this->originally_active)
            $this->is_active = !$this->is_active;
    }

    public function rules()
    {
        $request = new UpdateGroupRequest();
        $request->groupId = $this->groupId;
        $request->category_id = $this->category_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateGroupRequest())->messages();
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $group = Group::findOrFail($this->groupId);
                $before = $group->toArray();

                $group->update([
                    ...$this->only([
                        'name',
                        'category_id',
                        'coach_id',
                        'max_capacity',
                        'training_days',
                        'start_time',
                        'end_time',
                        'is_active'
                    ]),
                    'updated_by' => auth()->id(),
                ]);

                $after = $group->fresh()->toArray();
                $group->audit('groups.update', $before, $after, true);
                session()->flash('success', 'Grupo actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->groupId)) {
                $group = Group::find($this->groupId);
                if ($group)
                    $group->audit('groups.update', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al actualizar el grupo.');
        }
        return redirect()->route('groups.index');
    }

    public function render()
    {
        return view('livewire.groups.edit')->layout('layouts.app');
    }
}

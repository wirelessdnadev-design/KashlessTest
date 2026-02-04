<?php

namespace App\Livewire\Groups;

use Livewire\Component;
use App\Models\Group;
use App\Models\SportsCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreGroupRequest;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire 'Create' para crear un nuevo grupo.
 * Permite crear grupos con nombre, categoría, entrenador, capacidad, días y horarios.
 * @package App\Livewire\Groups
 * @author Ian Labrada
 * @version 1.0.0
 * @date 03/12/2025
 */
class Create extends Component
{
    public $name;
    public $category_id;
    public $coach_id;
    public $max_capacity;
    public $training_days = [];
    public $start_time;
    public $end_time;
    public $is_active = true;
    public $sportsCategories = [];
    public $coaches = [];

    public $availableDays = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
        'Sábado',
        'Domingo'
    ];

    public function mount()
    {
        $this->authorize('create', Group::class);
        $this->sportsCategories = SportsCategory::forUserComplexRelated()->where('is_active', true)->orderBy('name')->get();
        $this->coaches          = User::with('userProfile')
            ->whereHas('userProfile', function ($q) {
                $q->where('is_active', true);
            })
            ->applyScope()->get();
        $this->max_capacity = 20;
    }

    public function rules()
    {
        $request = new StoreGroupRequest();
        $request->category_id = $this->category_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreGroupRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $group = Group::create([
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
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                $group->audit('groups.create', null, $group->toArray(), true);

                session()->flash('success', 'Grupo creado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($group))
                $group->audit('groups.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear el grupo.');
        }
        return redirect()->route('groups.index');
    }

    public function render()
    {
        return view('livewire.groups.create')->layout('layouts.app');
    }
}

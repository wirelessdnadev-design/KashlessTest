<?php

namespace App\Livewire\SportsCategories;

use Livewire\Component;
use App\Models\SportsCategory;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreSportsCategoryRequest;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire 'Create' para crear una nueva categoría deportiva.
 * Permite crear categorías deportivas con nombre, año, unidad de negocio y estado activo/inactivo.
 * @package App\Livewire\SportsCategories
 * @author Ian Labrada
 * @version 1.0.0
 */
class Create extends Component
{
    public $name;
    public $year;
    public $business_unit_id;
    public $is_active     = true;
    public $businessUnits = [];

    public function mount()
    {
        $this->authorize('create', SportsCategory::class);
        $this->businessUnits = BusinessUnit::forUserComplex()->where('is_active', true)->get();
        $this->year = date('Y');
    }

    public function rules()
    {
        $request = new StoreSportsCategoryRequest();
        $request->business_unit_id = $this->business_unit_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreSportsCategoryRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $category = SportsCategory::create([
                    ...$this->only(['name', 'year', 'business_unit_id', 'is_active']),
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $category->audit('sports_categories.create', null, $category->toArray(), true);

                session()->flash('success', 'Categoría deportiva creada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($category))
                $category->audit('sports_categories.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear la categoría deportiva.');
        }
        return redirect()->route('sports-categories.index');
    }

    public function render()
    {
        return view('livewire.sports-categories.create')->layout('layouts.app');
    }
}

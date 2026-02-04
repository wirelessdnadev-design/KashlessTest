<?php

namespace App\Livewire\SportsCategories;

use App\Http\Requests\UpdateSportsCategoryRequest;
use Livewire\Component;
use App\Models\SportsCategory;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar una categoría deportiva.
 * Permite actualizar nombre, año, unidad de negocio y estado de la categoría.
 * @package App\Livewire\SportsCategories
 * @author Ian Labrada
 * @version 1.0.0
 */
class Edit extends Component
{
    public $categoryId;
    public $name = '';
    public $year;
    public $business_unit_id;
    public $is_active     = true;
    public $businessUnits = [];
    public $originally_active;

    public function mount($category)
    {
        $categoryModel           = SportsCategory::findOrFail($category);
        $this->authorize('update', $categoryModel);
        $this->categoryId        = $categoryModel->id;
        $this->name              = $categoryModel->name;
        $this->year              = $categoryModel->year;
        $this->business_unit_id  = $categoryModel->business_unit_id;
        $this->is_active         = $categoryModel->is_active;
        $this->originally_active = $this->is_active;
        $this->businessUnits     = BusinessUnit::forUserComplex()->where('is_active', true)->orWhere('id', $this->business_unit_id)->orderBy('name')->get();
    }

    public function toggleActive()
    {
        if (! $this->originally_active)
            $this->is_active = ! $this->is_active;
    }

    public function rules()
    {
        $request = new UpdateSportsCategoryRequest();
        $request->sportsCategoryId = $this->categoryId;
        $request->business_unit_id = $this->business_unit_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateSportsCategoryRequest())->messages();
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $category = SportsCategory::findOrFail($this->categoryId);
                $before = $category->toArray();

                $category->update([
                    ...$this->only(['name', 'year', 'business_unit_id', 'is_active']),
                    'updated_by' => auth()->id(),
                ]);

                $after = $category->fresh()->toArray();
                $category->audit('sports_categories.update', $before, $after, true);

                session()->flash('success', 'Categoría deportiva actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->categoryId)) {
                $category = SportsCategory::find($this->categoryId);
                if ($category)
                    $category->audit('sports_categories.update', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al actualizar la categoría deportiva.');
        }
        return redirect()->route('sports-categories.index');
    }

    public function render()
    {
        return view('livewire.sports-categories.edit')->layout('layouts.app');
    }
}

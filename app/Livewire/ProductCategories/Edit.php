<?php

namespace App\Livewire\ProductCategories;

use App\Http\Requests\UpdateProductCategoryRequest;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ProductCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar una categoría de producto.
 * Permite actualizar nombre, descripción, estado e imagen de la categoría.
 * @package App\Livewire\ProductCategories
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de update en la funcion mount
 *  y se acambio de message a success en el session flash
 */

/**
 * 12/11/2025
 * author Ian Labrada
 * version 1.0.3
 * se agrego el originalmente activo para saber si bloquear el input estado para que no pueda desactivar desde la vista edit
 */
class Edit extends Component
{
    use WithFileUploads;

    public $categoryId;
    public $name        = '';
    public $description = '';
    public $is_active   = true;
    public $image;
    public $currentImageUrl;
    public $originallyActive;

    public function mount($category)
    {
        $categoryModel          = ProductCategory::findOrFail($category);
        $this->authorize('update', $categoryModel);
        $this->categoryId       = $categoryModel->id;
        $this->name             = $categoryModel->name;
        $this->description      = $categoryModel->description;
        $this->is_active        = $categoryModel->is_active;
        $this->currentImageUrl  = $categoryModel->image_url;
        $this->originallyActive = $this->is_active;
    }
    public function toggleActive()
    {
        if (! $this->originallyActive)
            $this->is_active = ! $this->is_active;
    }
    public function rules()
    {
        $request = new UpdateProductCategoryRequest();
        $request->categoryId = $this->categoryId;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateProductCategoryRequest())->messages();
    }

    private function deleteImageFromDisk($imagePath)
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath))
            Storage::disk('public')->delete($imagePath);
    }

    public function removeImage()
    {
        if ($this->image) {
            $this->image = null;
            return;
        }

        $this->deleteImageFromDisk($this->currentImageUrl);

        $category = ProductCategory::findOrFail($this->categoryId);
        $category->update([
            'image_url'  => null,
            'updated_by' => auth()->id(),
        ]);

        $this->currentImageUrl = null;
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $category = ProductCategory::findOrFail($this->categoryId);
                $before = $category->toArray();
                $imageUrl = $this->currentImageUrl;

                if ($this->image) {
                    $this->deleteImageFromDisk($category->image_url);
                    $imageUrl = $this->image->store('logos', 'public');
                }

                $category->update([
                    ...$this->only(['name', 'description', 'is_active']),
                    'slug'       => Str::slug($validated['name']),
                    'image_url'  => $imageUrl,
                    'updated_by' => auth()->id(),
                ]);

                $after = $category->fresh()->toArray();
                $category->audit('product_categories.update', $before, $after, true);

                session()->flash('success', 'Categoría actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->categoryId)) {
                $category = ProductCategory::find($this->categoryId);
                if ($category)
                    $category->audit('product_categories.update', null, null, false, $e->getMessage());
            }

            session()->flash('error', 'Ocurrió un error al actualizar la categoría.');
        }

        return redirect()->route('product-categories.index');
    }

    public function render()
    {
        return view('livewire.product-categories.edit')->layout('layouts.app');
    }
}

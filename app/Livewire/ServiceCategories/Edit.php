<?php

namespace App\Livewire\ServiceCategories;

use App\Http\Requests\UpdateServiceCategoryRequest;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ServiceCategory;
use App\Models\BusinessType;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar una categoría de servicio.
 * Permite actualizar nombre, tipo de negocio, estado e imagen de la categoría.
 * @package App\Livewire\ServiceCategories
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
 * 10/23/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el envio del id del category al UpdateServiceCategoryRequest para la validacion unica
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
    public $name = '';
    public $business_type_id;
    public $is_active = true;
    public $image;
    protected $slug;
    protected $code;
    public $currentImageUrl;
    public $businessTypes = [];
    public $originally_active;

    public function mount($category)
    {
        $categoryModel           = ServiceCategory::findOrFail($category);
        $this->authorize('update', $categoryModel);
        $this->categoryId        = $categoryModel->id;
        $this->name              = $categoryModel->name;
        $this->business_type_id  = $categoryModel->business_type_id;
        $this->is_active         = $categoryModel->is_active;
        $this->currentImageUrl   = $categoryModel->image_url;
        $this->originally_active = $this->is_active;
        $this->businessTypes     = BusinessType::where('is_active',true)->orWhere('id', $this->business_type_id)->orderBy('name')->get();
    }
    public function toggleActive()
    {
        if (! $this->originally_active)
            $this->is_active = ! $this->is_active;
    }
    public function rules()
    {
        $request = new UpdateServiceCategoryRequest();
        $request->serviceCategoryId = $this->categoryId;
        $request->business_type_id = $this->business_type_id;
        return $request->rules();
    }

    public function messages()
    {
        return(new UpdateServiceCategoryRequest())->messages();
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

        $category = ServiceCategory::findOrFail($this->categoryId);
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
                $category = ServiceCategory::findOrFail($this->categoryId);
                $before = $category->toArray();

                $imageUrl = $this->currentImageUrl;
                if ($this->image) {
                    $this->deleteImageFromDisk($category->image_url);
                    $imageUrl = $this->image->store('logos', 'public');
                }

                $category->update([
                    ...$this->only(['name', 'business_type_id', 'is_active']),
                    'slug'       => Str::slug($validated['name']),
                    'image_url'  => $imageUrl,
                    'updated_by' => auth()->id(),
                ]);

                $after = $category->fresh()->toArray();

                $category->audit('service_categories.update', $before, $after, true);

                session()->flash('success', 'Categoría de servicio actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->categoryId)) {
                $category = ServiceCategory::find($this->categoryId);
                if ($category)
                    $category->audit('service_categories.update', null, null, false, $e->getMessage());
            }

            session()->flash('error', 'Ocurrió un error al actualizar la categoría de servicio.');
        }
        return redirect()->route('service-categories.index');
    }

    public function render()
    {
        return view('livewire.service_categories.edit')->layout('layouts.app');
    }
}

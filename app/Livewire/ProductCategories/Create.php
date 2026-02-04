<?php

namespace App\Livewire\ProductCategories;

use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use App\Http\Requests\StoreProductCategoryRequest;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire 'Create' para crear un nueva categoria producto.
 * Permite crear categoria con nombre,descripcion , imagen y estado activo/inactivo entre otros.
 * @package App\Livewire\ProductCategories
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de create en la funcion mount
 *  y se acambio de message a success en el session flash
 */

class Create extends Component
{
    use WithFileUploads;

    public $name;
    public $description;
    public $is_active = true;
    public $image;
    protected $code;
    protected $slug;

    public function mount()
    {
        $this->authorize('create', ProductCategory::class);
    }

    public function rules()
    {
        $rules = (new StoreProductCategoryRequest())->rules();
        return $rules;
    }

    public function messages()
    {
        return (new StoreProductCategoryRequest())->messages();
    }

    public function removeImage()
    {
        $this->reset('image');
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $image_url = $this->image ? $this->image->store('logos', 'public') : null;

                $category = ProductCategory::create([
                    ...$this->only(['name', 'description']),
                    'code'       => Str::upper(Str::random(32)),
                    'slug'       => Str::slug($this->name),
                    'is_active'  => $this->is_active,
                    'image_url'  => $image_url,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                $category->audit('product_categories.create', null, $category->toArray(), true);

                session()->flash('success', 'Categoría creada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($category))
                $category->audit('product_categories.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear la categoría.');
        }
        return redirect()->route('product-categories.index');
    }

    public function render()
    {
        return view('livewire.product-categories.create')->layout('layouts.app');
    }
}


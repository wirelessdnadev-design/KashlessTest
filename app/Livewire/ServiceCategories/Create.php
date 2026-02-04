<?php

namespace App\Livewire\ServiceCategories;

use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\ServiceCategory;
use App\Models\BusinessType;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use App\Http\Requests\StoreServiceCategoryRequest;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire 'Create' para crear una nueva categoría de servicio.
 * Permite crear categorías de servicio con nombre, tipo de negocio, imagen y estado activo/inactivo entre otros.
 * @package App\Livewire\ServiceCategories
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
    public $business_type_id;
    public $is_active     = true;
    public $image;
    protected $code;
    protected $slug;
    public $businessTypes = [];

    public function mount()
    {
        $this->authorize('create', ServiceCategory::class);
        $this->businessTypes = BusinessType::where('is_active',true)->orderBy('name')->get();
    }

    public function rules()
    {
        $request = new StoreServiceCategoryRequest();
        $request->business_type_id = $this->business_type_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreServiceCategoryRequest())->messages();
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
                $this->slug = Str::slug($this->name);

                $category = ServiceCategory::create([
                    ...$this->only(['name', 'business_type_id', 'is_active']),
                    'code'       => Str::upper(Str::random(32)),
                    'slug'       => $this->slug,
                    'image_url'  => $image_url,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $category->audit('service_categories.create', null, $category->toArray(), true);

                session()->flash('success', 'Categoría de servicio creada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($category))
                $category->audit('service_categories.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear la categoría de servicio.');
        }
        return redirect()->route('service-categories.index');
    }

    public function render()
    {
        return view('livewire.service_categories.create')->layout('layouts.app');
    }
}

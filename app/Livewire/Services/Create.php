<?php

namespace App\Livewire\Services;

use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreServiceRequest;

/**
 * Componente Livewire 'Create' para crear un nuevo servicio.
 * Permite crear servicio con nombre, descripción, precio, estado, categoría e imagen.
 * @package App\Livewire\Services
 * @author Ian Labrada
 * @version 1.0.0
 */

class Create extends Component
{
    use WithFileUploads;

    public $name;
    public $description;
    public $price;
    public $is_active = true;
    public $category_id;
    public $image;
    protected $code;
    protected $slug;

    public function mount()
    {
        $this->authorize('create', Service::class);
    }

    public function rules()
    {
        $rules = (new StoreServiceRequest())->rules();
        return $rules;
    }

    public function messages()
    {
        return (new StoreServiceRequest())->messages();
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
                $image_url = $this->image ? $this->image->store('service-images', 'public') : null;

                $service = Service::create([
                    ...$this->only(['name', 'description', 'price', 'is_active', 'category_id']),
                    'code'       => Str::upper(Str::random(32)),
                    'slug'       => Str::slug($this->name),
                    'image_url'  => $image_url,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                $service->audit('services.create', null, $service->toArray(), true);

                session()->flash('success', '¡Servicio creado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($service))
                $service->audit('services.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear el servicio.');
        }

        return redirect()->route('services.index');
    }

    public function render()
    {
        $categories = ServiceCategory::visibleByUser(auth()->user(),true)->get();
        return view('livewire.services.create', [
            'categories' => $categories
        ])->layout('layouts.app');
    }
}

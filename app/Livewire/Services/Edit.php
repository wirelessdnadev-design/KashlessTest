<?php

namespace App\Livewire\Services;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateServiceRequest;

/**
 * Componente Livewire para editar un servicio.
 * Permite actualizar nombre, descripción, precio, estado, categoría e imagen del servicio.
 * @package App\Livewire\Services
 * @author Ian Labrada
 * @version 1.0.0
 */

class Edit extends Component
{
    use WithFileUploads;

    public $serviceId;
    public $name        = '';
    public $description = '';
    public $price;
    public $is_active   = true;
    public $category_id;
    public $image;
    public $currentImageUrl;

    public function mount($service)
    {
        $serviceModel = Service::findOrFail($service);
        $this->authorize('update', $serviceModel);
        $this->serviceId        = $serviceModel->id;
        $this->name             = $serviceModel->name;
        $this->description      = $serviceModel->description;
        $this->price            = $serviceModel->price;
        $this->is_active        = $serviceModel->is_active;
        $this->category_id      = $serviceModel->category_id;
        $this->currentImageUrl  = $serviceModel->image_url;
    }

    public function rules()
    {
        $request = new UpdateServiceRequest();
        $request->serviceId = $this->serviceId;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateServiceRequest())->messages();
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

        $service = Service::findOrFail($this->serviceId);
        $service->update([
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
                $service = Service::findOrFail($this->serviceId);
                $before = $service->toArray();
                $imageUrl = $this->currentImageUrl;

                if ($this->image) {
                    $this->deleteImageFromDisk($service->image_url);
                    $imageUrl = $this->image->store('service-images', 'public');
                }

                $service->update([
                    ...$this->only(['name', 'description', 'price', 'is_active', 'category_id']),
                    'slug'       => Str::slug($validated['name']),
                    'image_url'  => $imageUrl,
                    'updated_by' => auth()->id(),
                ]);

                $after = $service->fresh()->toArray();
                $service->audit('services.update', $before, $after, true);

                session()->flash('success', 'Servicio actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->serviceId)) {
                $service = Service::find($this->serviceId);
                if ($service)
                    $service->audit('services.update', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al actualizar el servicio.');
        }
        return redirect()->route('services.index');
    }

    public function render()
    {
        $categories = ServiceCategory::visibleByUser(auth()->user())->get();
        return view('livewire.services.edit', [
            'categories' => $categories
        ])->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\SystemConfigurations;

use App\Models\BusinessType;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\SystemConfiguration;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * Agregando generacion de registros para organizador de torneos
 * y cargando relacion de categoria en servicios para evitar N+1
 * @author Ian Labrada
 * @date 2026-01-15
 */

class Index extends Component
{
    use WithFileUploads;

    public $configs = [];
    public $services = [];
    public $businessTypes = [];
    public $currentGroup = 'generate_records';
    public $logoUpload = [];

    public $groups = [
        'generate_records' => 'Generación de Registros',
        'business' => 'Horarios de Operación',
        'appearance' => 'Apariencia',
        'business_types' => 'Tipos de Negocio',
        'referee_fees' => 'Servicios de Arbitrajes',
        'generate_records_organizer_tournament' => 'Generación de Registros Organizador de Torneos',
    ];

    public function mount()
    {
        $this->authorize('update', SystemConfiguration::class);
        $this->loadConfigs();
        $this->services = Service::query()
            ->where('is_active', true)
            ->select('id', 'name', 'category_id')
            ->with('category:id,name')
            ->orderBy('name')
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'category' => $s->category?->name,
            ])
            ->values()
            ->toArray();
        $this->businessTypes = BusinessType::where('is_active', true)->orderBy('name')->get();
    }

    public function loadConfigs()
    {
        $allConfigs = SystemConfiguration::where('is_active', true)
            ->orderBy('group')
            ->orderBy('label')
            ->get();

        $this->configs = $allConfigs->groupBy('group')->toArray();
    }

    public function save()
    {
        try {
            DB::transaction(function () {
                if (!isset($this->configs[$this->currentGroup])) {
                    return;
                }

                $updatedConfigs = [];

                if (!empty($this->logoUpload)) {
                    foreach ($this->logoUpload as $configId => $file) {
                        $this->uploadLogo($configId);
                    }
                }

                foreach ($this->configs[$this->currentGroup] as $configData) {
                    $config = SystemConfiguration::find($configData['id']);

                    if ($config && $config->type !== 'logo') {
                        $before = $config->toArray();

                        $config->update([
                            'value' => $configData['value'] ?? null,
                        ]);
                        $after = $config->fresh()->toArray();

                        $config->audit('system_configurations.update', $before, $after, true);

                        $updatedConfigs[] = $config->key;
                    }
                }

                SystemConfiguration::clearCache();

                session()->flash('success', 'Configuraciones guardadas correctamente');
            });
        } catch (\Throwable $e) {
            if (isset($this->configs[$this->currentGroup])) {
                $firstConfig = SystemConfiguration::first();
                if ($firstConfig) {
                    $firstConfig->audit('system_configurations.update', null, null, false, $e->getMessage());
                }
            }
            session()->flash('error', 'Ocurrió un error al guardar las configuraciones ');
        }
    }

    public function uploadLogo($configId)
    {
        $this->validate([
            "logoUpload.{$configId}" => 'required|image|max:2048',
        ]);

        if (!isset($this->logoUpload[$configId])) {
            return;
        }

        $path = $this->logoUpload[$configId]->store('logos', 'public');

        $config = SystemConfiguration::find($configId);

        if ($config) {
            if ($config->value &&
                $config->value !== 'logos/default.png' &&
                Storage::disk('public')->exists($config->value)) {
                Storage::disk('public')->delete($config->value);
            }

            $config->value = $path;
            $config->save();

            SystemConfiguration::clearCache();
        }

        unset($this->logoUpload[$configId]);
        $this->loadConfigs();
    }

    public function render()
    {
        return view('livewire.system-configurations.index')->layout('layouts.app');
    }
}

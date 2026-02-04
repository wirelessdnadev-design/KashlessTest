<?php

namespace App\Livewire\Concessions;

use App\Http\Requests\UpdateConcessionRequest;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\Concession;
use App\Models\Complex;
use App\Models\ConcessionType;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

/**
 * Componente Livewire 'Edit' para modificar una nueva concesión.
 * @package App\Livewire\Concessions
 * @author Eduardo Galindo
 * @version 1.0.0
 */

/**
 * Se actualiza el componente de edición de concesiones para incluir el uso de transacciones
 * de base de datos y manejo de errores, ademas de inlcuir el registro de auditoria.
 * Se agrega el policie de autorización para controlar el acceso a la edición de concesiones basado en roles y permisos.
 * @author Julio Flores
 * @version 1.0.1
 * @since 10/29/2025
 */

class Edit extends Component
{
    use WithFileUploads;
    use FiltersByComplex;

    public $concessionId;
    public $logo_url = null;
    public $currentLogoUrl;
    public $name;
    public $store_number;
    public $phone;
    public $complex_id;
    public $concession_type_id;
    public $is_active = true;
    public $userScopeLevel;

    protected function rules()
    {
        return (new UpdateConcessionRequest())->rules();
    }

    protected function messages()
    {
        return (new UpdateConcessionRequest())->messages();
    }

    public function mount(Concession $concession)
    {
        $this->authorize('update', Concession::class);
        $this->concessionId         = $concession->id;
        $this->name                 = $concession->name;
        $this->store_number         = $concession->store_number;
        $this->phone                = $concession->phone;
        $this->complex_id           = $concession->complex_id;
        $this->concession_type_id   = $concession->concession_type_id;
        $this->is_active            = $concession->is_active;
        $this->logo_url             = null;
        $this->currentLogoUrl       = $concession->logo_url;
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none') {
            $this->complex_id = self::getUserComplexId();
        }
    }


    public function removeLogo()
    {
        $this->logo_url = null;
        $this->currentLogoUrl = null;
    }

    public function update()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $concession = Concession::findOrFail($this->concessionId);
                $before = $concession->toArray();

                $logo_url = $concession->logo_url;
                if ($this->logo_url) {
                    if ($concession->logo_url && Storage::disk('public')->exists($concession->logo_url)) {
                        Storage::disk('public')->delete($concession->logo_url);
                    }
                    $logo_url = $this->logo_url->store('logos', 'public');
                }

                $concession->update([
                    ...$this->only('name', 'store_number', 'phone', 'complex_id', 'concession_type_id'),
                    /*'name' => $this->name,
                    'store_number' => $this->store_number,
                    'phone' => $this->phone,
                    'complex_id' => $this->complex_id,
                    'concession_type_id' => $this->concession_type_id,*/
                    'logo_url' => $logo_url,
                    'is_active' => $this->is_active,
                    'slug' => Str::slug($this->name),
                    'updated_by' => Auth::id(),
                ]);
                $after = $concession->fresh()->toArray();
                $concession->audit('concessions.update', $before, $after, true);

            });

            session()->flash('success', 'Concesión actualizada correctamente!');
            return redirect()->route('concessions.index');

        } catch (\Throwable $e) {
            if (isset($concession)) {
                $concession->audit(
                    'concessions.update',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrió un error al actualizar la concesión.');
            throw $e;
        }
    }

    public function render()
    {
        $complex = Complex::applyScope()
            ->where('is_active', true)
            ->get();

        return view('livewire.concessions.edit', [
            'complexes' => $complex,
            'types' => ConcessionType::where('is_active', 1)->get(),
        ])->layout('layouts.app');
    }
}

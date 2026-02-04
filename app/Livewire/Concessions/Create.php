<?php

namespace App\Livewire\Concessions;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\Concession;
use App\Models\Complex;
use App\Models\ConcessionType;
use Livewire\WithFileUploads;
use App\Http\Requests\StoreConcessionRequest;
use App\Traits\FiltersByComplex;

/**
 * Componente Livewire 'Create' para registrar una nueva concesión.
 * Utiliza StoreConcessionRequest para la validación centralizada.
 * Maneja la subida de logos y creación de concesiones.
 * @package App\Livewire\Concessions
 * @author Eduardo Galindo
 * @version 1.0.0
 */

/**
 * Se actualiza el componente de creación de concesiones para incluir el uso de transacciones
 * de base de datos y manejo de errores, ademas de inlcuir el registro de auditoria.
 * Se agrega el policie de autorización para controlar el acceso a la creación de concesiones.
 * @author Julio Flores
 * @version 1.0.1
 * @since 10/29/2025
 */
class Create extends Component
{
    use WithFileUploads;
    use FiltersByComplex;

    public $logo_url;
    public $existingLogo;
    public $existingLogoPath;
    public $name;
    public $store_number;
    public $phone;
    public $complex_id;
    public $concession_type_id;
    public $is_active = true;
    public $userScopeLevel;


    protected function rules()
    {
        return (new StoreConcessionRequest())->rules();
    }


    protected function messages()
    {
        return (new StoreConcessionRequest())->messages();
    }


    public function updatedLogoUrl()
    {
        $this->validate([
            'logo_url' => 'image|max:5120',
        ]);
    }

    public function removeLogo()
    {
        $this->logo_url = null;
        $this->existingLogo = null;
        $this->existingLogoPath = null;
    }

    public function mount()
    {
        $this->authorize('create', Concession::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none') {
            $this->complex_id = self::getUserComplexId();
        }
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $logoPath = $this->logo_url ? $this->logo_url->store('concessions/logos', 'public') : null;
                $concession = Concession::create([
                    ...$this->only('name', 'store_number', 'phone', 'complex_id', 'concession_type_id'),
                    'code' => Str::upper(Str::random(32)),
                    'logo_url' => $logoPath,
                    'is_active' => $this->is_active,
                    'slug' => Str::slug($this->name),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $after = $concession->toArray();
                $concession->audit('concessions.create', null, $after, true);
            });

            session()->flash('success', 'Concesión creada exitosamente.');
            return redirect()->route('concessions.index');

        } catch (\Throwable $e) {
            if (isset($concession)) {
                $concession->audit(
                    'concessions.create',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrio un error al crear la concesión');
            throw $e;
        }
    }

    /**
     * Renderiza la vista con los datos necesarios
     */
    public function render()
    {
        $complex = Complex::applyScope()
            ->where('is_active', true)
            ->get();

        return view('livewire.concessions.create', [
            'types' => ConcessionType::where('is_active', 1)->get(),
            'complexes' => $complex,
        ])->layout('layouts.app');
    }
}

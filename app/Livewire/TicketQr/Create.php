<?php

namespace App\Livewire\TicketQr;

use App\Http\Requests\StoreTicketQrRequest;
use App\Models\Concession;
use App\Models\TicketQr;
use App\Models\BusinessUnit;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire para la creación de un Ticket QR
 * Utiliza las reglas de validación y mensajes definidas en StoreTicketQrRequest
 * Permite al usuario ingresar detalles como nombre, unidad de negocio, concesión, URL y estado activo
 * Incluye mensajes de sesión para notificar al usuario sobre el éxito de la operación
 * @package App\Livewire\TicketQr
 * @author Julio Flores
 * @since 2025-10-17
 * @version 1.0.0
 */

/**
 * Se actualizó la funcionalidad de creación de Ticket QR para incluir auditoría y transactions.
 * Ahora, al crear un Ticket QR, se registra un evento de auditoría que captura
 * el estado después de la creación del Ticket QR en el sistema.
 * Se agregan las políticas de autorización para asegurar que solo usuarios con permisos adecuados
 * puedan crear Tickets QR.
 * @author Julio Flores
 * @since 2025-11-06
 * @version 1.0.1
 */
class Create extends Component
{
    use FiltersByComplex;

    public $name;
    public $slug;
    public $business_unit_id;
    public $concession_id;
    public $url;
    public $businessUnits;
    public $concessions;
    public $is_active = true;
    public $userScopeLevel;
    public $complex_id;

    public function rules ()
    {
        return (new StoreTicketQrRequest())->rules ();
    }

    public function messages ()
    {
        return (new StoreTicketQrRequest())->messages ();
    }

    public function mount()
    {
        $this->authorize('create', TicketQr::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
        {
            $this->complex_id = self::getUserComplexId();
        }
        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();
        $this->concessions = Concession::forUserComplex()
            ->where('is_active', true)
            ->get();
    }

    public function updatedBusinessUnitId($value)
    {
        if ($value)
            $this->concession_id = null;
    }

    public function updatedConcessionId($value)
    {
        if ($value)
            $this->business_unit_id = null;
    }

    public function save()
    {
        $this->validate ();
        try {
            DB::transaction(function () {
                 $ticketQr = TicketQr::create([
                     ...$this->only(['name', 'business_unit_id', 'concession_id', 'url']),
                     'is_active'        => $this->is_active,
                     'code'             => Str::upper(Str::random(32)),
                     'slug'             => Str::slug($this->name),
                     'created_by'       => Auth::id(),
                     'updated_by'       => Auth::id(),
                 ]);

                 $after = $ticketQr->toArray();
                 $ticketQr->audit('ticket_qrs.create', null, $after, true);
                session()->flash('success', 'Ticket QR creado correctamente.');
            });

        } catch (\Throwable $e) {
            if (isset($ticketQr))
            {
                $ticketQr->audit('ticket_qrs.create', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrio un error al crear el Ticket Qr.');
        }
        return redirect()->route('ticket-qr.index');
    }

    public function render()
    {
        return view('livewire.ticket-qr.create',[
            $this->businessUnits,
            $this->concessions,
        ])->layout('layouts.app');
    }
}

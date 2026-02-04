<?php

namespace App\Livewire\TicketQr;

use App\Http\Requests\UpdateTicketQrRequest;
use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\TicketQr;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire para editar un Ticket QR.
 * Este componente maneja la lógica de edición de un Ticket QR,
 * incluyendo la validación de datos mediante UpdateTicketQrRequest.
 * Redirige a la lista de Tickets QR tras una actualización exitosa.
 * Muestra mensajes de éxito utilizando sesiones.
 * @package App\Livewire\TicketQr
 * @author Julio Flores
 * @since 2025-10-17
 * @version 1.0.0
 */

/**
 * Se actualizó la funcionalidad de actualización de Ticket QR para incluir auditoría y transactions.
 * Ahora, al actualizar un Ticket QR, se registra un evento de auditoría que captura
 * el estado antes y después de la actualización del Ticket QR en el sistema.
 * Se agregan las políticas de autorización para asegurar que solo usuarios con permisos adecuados
 * puedan actualizar Tickets QR.
 * @author Julio Flores
 * @since 2025-11-06
 * @version 1.0.1
 */
class Edit extends Component
{
    use FiltersByComplex;
    public $ticketQr;
    public $ticketQrId;
    public $businessUnits;
    public $concessions;
    public $name;
    public $slug;
    public $url;
    public $is_active = true;
    public $business_unit_id;
    public $concession_id;
    public $userScopeLevel;
    public $complex_id;

    public function rules ()
    {
        return (new UpdateTicketQrRequest())->rules ();
    }

    public function messages ()
    {
        return (new UpdateTicketQrRequest())->messages ();
    }

    public function mount(TicketQr $ticketQr)
    {
        $this->authorize('update', TicketQr::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none'){
            $this->complex_id = self::getUserComplexId();
        }
        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();
        $this->concessions = Concession::forUserComplex()
            ->where('is_active', true)
            ->get();

        $this->ticketQr         = $ticketQr;
        $this->ticketQrId       = $ticketQr->id;
        $this->name             = $ticketQr->name;
        $this->url              = $ticketQr->url;
        $this->is_active        = $ticketQr->is_active;
        $this->business_unit_id = $ticketQr->business_unit_id;
        $this->concession_id    = $ticketQr->concession_id;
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

    public function update()
    {
        $validated = $this->validate();
        try {
            DB::transaction(function () use ($validated) {
                $ticketQr = $this->ticketQr;
                $before = $ticketQr->toArray();
                $ticketQr->update([
                    ...$this->only(['name','business_unit_id','concession_id','url', 'is_active']),
                    'slug'             => Str::slug($validated['name']),
                    'updated_by'       => Auth::id(),
                ]);
                $after = $ticketQr->fresh()->toArray();
                $ticketQr->audit('ticket_qrs.update', $before, $after, true);
                session()->flash('success', 'Ticket QR actualizada correctamente!');
            });
        } catch (\Throwable $e){
            if (isset($this->ticketQr)){
                $this->ticketQr->audit('ticket_qrs.update', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrion un error al actualizar el Ticket QR');
        }
        return redirect()->route('ticket-qr.index');
    }

    public function render()
    {
        return view('livewire.ticket-qr.edit')->layout('layouts.app');
    }
}

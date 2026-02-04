<?php

namespace App\Livewire\TicketQr;

use App\Models\TicketQr;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente Livewire para listar Tickets QR con paginación.
 * Muestra los Tickets QR ordenados por fecha de creación en orden descendente.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * Utiliza la vista 'livewire.ticket-qr.index' para renderizar la lista.
 * @package App\Livewire\TicketQr
 * @author Julio Flores
 * @since 2025-10-17
 * @version 1.0.0
 */

/**
 * Se actualizó la funcionalidad de desactivación de Ticket QR para incluir auditoría y transactions.
 * Ahora, al desactivar un Ticket QR, se registra un evento de auditoría que captura
 * el estado antes y después de la desactivación de los Tickets QR en el sistema.
 * Se agregan las políticas de autorización para asegurar que solo usuarios con permisos adecuados
 * puedan desactivar Tickets QR.
 * @author Julio Flores
 * @since 2025-11-06
 * @version 1.0.1
 */
class Index extends Component
{
    use WithPagination;
    protected $perPage = 10;

    public function listar()
    {
        return TicketQr::with(['businessUnit', 'concession'])
            ->forUserComplexRelated()
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);
    }
    public function mount()
    {
        try {
            $this->authorize('view', TicketQr::class);
        } catch (AuthorizationException $e) {
            session()->flash('info', 'No cuentas con los permisos para acceder a este módulo.');
            return redirect()->route('dashboard');
        }
    }

    public $confirmationDeactivate = false;
    public $ticketQrToDeactivate;
    public function confirmDeactivate(TicketQr $ticketQrId)
    {
        $this->ticketQrToDeactivate     = $ticketQrId;
        $this->confirmationDeactivate   = true;
    }

    public function deactivate()
    {
        if(!$this->ticketQrToDeactivate)
            return;
        try{
           DB::transaction(function (){
               $ticketQr = $this->ticketQrToDeactivate;
               $before = $ticketQr->toArray();

               $ticketQr->update(['is_active' => false]);
               $after = $ticketQr->fresh()->toArray();

               $ticketQr->audit('ticket_qrs.deactivate', $before, $after, true);
           });
           session()->flash('success', 'El ticketQr se ha desactivado correctamente.');
        } catch (\Throwable $e) {
            if ($this->ticketQrToDeactivate)
            {
                $this->ticketQrToDeactivate->audit(
                    'ticket_qrs.deactivate',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ha ocurrido un error al desactivar el ticketQr.');
        }
        $this->reset(['confirmationDeactivate', 'ticketQrToDeactivate']);
    }

    public function render()
    {
        return view('livewire.ticket-qr.index',[
            'ticketsQr' => $this->listar(),
        ])->layout('layouts.app');
    }
}

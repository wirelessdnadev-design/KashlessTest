<?php

namespace App\Livewire\TicketMessage;

use App\Models\TicketMessage;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente Livewire para listar Mensajes de Ticket con paginación.
 * Muestra los Mensajes de Ticket ordenados por fecha de creación en orden descendente.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * Utiliza la vista 'livewire.ticket-message.index' para renderizar la lista.
 * @package App\Livewire\TicketMessage
 * @author Julio Flores
 * @since 2025-10-17
 * @version 1.0.0
 */

/**
 * Se actualizó el componente para listar Mensajes de Ticket con paginacion.
 * Se agregó la autorización en la funcion mount para verificar permisos de visualización.
 * En caso de no tener permisos, se redirige al usuario al dashboard con un mensaje informativo.
 * Se agrega la funcionalidad para desactivar mensajes de ticket con confirmacion
 * Se aplican las politicas de visualizacion y desactivacion,
 * Ademas de aplicar el uso de transacciones y registro de auditoría.
 * @author Julio Flores
 * @version 1.0.1
 * @since 04-11-2025
 */
class Index extends Component
{
    use WithPagination;
    protected $perPage = 10;

    public function listar()
    {
        return TicketMessage::with(['businessUnit', 'concession'])
            ->forUserComplexRelated()
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);
    }
    public function mount()
    {
        try {
            $this->authorize('view', TicketMessage::class);
        } catch (AuthorizationException $e) {
            session()->flash('info', 'No cuentas con los permisos para acceder a este módulo.');
            return redirect()->route('dashboard');
        }
    }

    public $confirmationDeactivate = false;
    public $ticketMessageToDeactivate;
    public function confirmDeactivate(TicketMessage $ticketMessageId)
    {
        $this->ticketMessageToDeactivate    = $ticketMessageId;
        $this->confirmationDeactivate       = true;
    }

    public function deactivate()
    {
        if(!$this->ticketMessageToDeactivate)
            return;
        try{
           DB::transaction(function (){
               $ticketMessage = $this->ticketMessageToDeactivate;
               $before = $ticketMessage->toArray();

               $this->ticketMessageToDeactivate->update(['is_active' => false]);
               $after = $ticketMessage->fresh()->toArray();

               $ticketMessage->audit('ticket_messages.deactivate', $before, $after, true);
           });
           session()->flash('success', 'El Mensaje de Ticket ha sido desactivado correctamente.');
        } catch (\Throwable $e){
            if ($this->ticketMessageToDeactivate){
                $this->ticketMessageToDeactivate->audit('ticket_messages.deactivate', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ha ocurrido un error al desactivar el Mensaje de Ticket.');
        }
        $this->confirmationDeactivate       = false;
        $this->ticketMessageToDeactivate    = null;
    }

    public function render()
    {
        return view('livewire.ticket-message.index',[
            'ticketsMessage' => $this->listar(),
        ])->layout('layouts.app');
    }
}

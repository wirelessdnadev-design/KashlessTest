<?php

namespace App\Livewire\TicketMessage;

use App\Http\Requests\UpdateTicketMessageRequest;
use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\TicketMessage;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Componente Livewire para editar un Mensaje de Ticket.
 * Este componente maneja la lógica de edición de un Mensaje de Ticket,
 * incluyendo la validación de datos mediante UpdateTicketMessageRequest.
 * Redirige a la lista de Mensajes de Ticket tras una actualización exitosa.
 * Muestra mensajes de éxito utilizando sesiones.
 * @package App\Livewire\TicketMessage
 * @author Julio Flores
 * @since 2025-10-17
 * @version 1.0.0
 */
/**
 * Se actualizo el componente para inlcuir el uso de politicas de autorización
 * se agrega el manejo de transactions y el registro de auditorias en la actualización
 * de mensajes de ticket.
 * @author Julio Flores
 * @since 2025-11-06
 * @version 1.0.1
 */
class Edit extends Component
{
    use FiltersByComplex;
    public $ticketMessage;
    public $businessUnits;
    public $concessions;
    public $content;
    public $is_active = true;
    public $business_unit_id;
    public $concession_id;
    public $userScopeLevel;
    public $complex_id;

    public function rules()
    {
        return (new UpdateTicketMessageRequest())->rules ();
    }

    public function messages()
    {
        return (new UpdateTicketMessageRequest())->messages ();
    }

    public function mount(TicketMessage $ticketMessage)
    {
        $this->authorize('update', TicketMessage::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
            $this->complex_id = self::getUserComplexId();

        $this->businessUnits    = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();
        $this->concessions      = Concession::forUserComplex()
            ->where('is_active', true)
            ->get();

        $this->ticketMessage    = $ticketMessage;
        $this->content          = $ticketMessage->content;
        $this->is_active        = $ticketMessage->is_active;
        $this->business_unit_id = $ticketMessage->business_unit_id;
        $this->concession_id    = $ticketMessage->concession_id;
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
        $this->validate();
        try {
            DB::transaction(function () {
                $ticketMessage = $this->ticketMessage;
                $before = $ticketMessage->toArray();
                $ticketMessage->update([
                    ...$this->only('content', 'business_unit_id', 'concession_id', 'is_active'),
                    'updated_by'       => Auth::id(),
                ]);
                $after = $ticketMessage->fresh()->toArray();
                $ticketMessage->audit('ticket_messages.update', $before, $after, true);

                session()->flash('success', 'Mensaje de Ticket actualizado correctamente.');
            });
        } catch (\Throwable $e) {
            if (isset($this->ticketMessage))
                $this->ticketMessage->audit('ticket_messages.update', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al actualizar el Mensaje de Ticket.');
        }
        return redirect()->route('ticket-message.index');
    }

    public function render()
    {
        return view('livewire.ticket-message.edit')->layout('layouts.app');
    }
}

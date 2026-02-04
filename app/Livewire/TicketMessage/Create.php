<?php

namespace App\Livewire\TicketMessage;

use App\Http\Requests\StoreTicketMessageRequest;
use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\TicketMessage;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire para la creación de un Mensaje de Ticket
 * Utiliza las reglas de validación y mensajes definidas en StoreTicketMessageRequest
 * Permite al usuario ingresar detalles como contenido del mensaje, unidad de negocio, concesión y estado activo
 * Incluye mensajes de sesión para notificar al usuario sobre el éxito de la operación
 * @package App\Livewire\TicketMessage
 * @author Julio Flores
 * @since 2025-10-17
 * @version 1.0.0
 */

/**
 * Se actualizo el componente para inlcuir el uso de politicas de autorización
 * se agrega el manejo de transactions y el registro de auditorias en la creación de mensajes de ticket.
 * @author Julio Flores
 * @since 2025-11-06
 * @version 1.0.1
 */
class Create extends Component
{
    use FiltersByComplex;

    public $content;
    public $business_unit_id;
    public $concession_id;
    public $is_active = true;
    public $businessUnits;
    public $concessions;
    public $userScopeLevel;
    public $complex_id;

    public function rules()
    {
        return (new StoreTicketMessageRequest())->rules();
    }

    public function messages()
    {
        return (new StoreTicketMessageRequest())->messages();
    }

    public function mount()
    {
        $this->authorize('create', TicketMessage::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
        {
            $this->complex_id = self::getUserComplexId();
        }
        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();
        $this->concessions   = Concession::forUserComplex()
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
        $this->validate();
        try {
            DB::transaction(function () {
                $ticketMessage = TicketMessage::create([
                    ...$this->only('content', 'business_unit_id', 'concession_id', 'is_active'),
                    'code'             => Str::upper(Str::random(32)),
                    'created_by'       => Auth::id(),
                    'updated_by'       => Auth::id(),
                ]);

                $after = $ticketMessage->toArray();
                $ticketMessage->audit('ticket_messages.create', null, $after, true);

                session()->flash('success', 'Mensaje de Ticket creado correctamente.');
            });
        } catch (\Throwable $e){
            if (isset($ticketMessage))
                $ticketMessage->audit('ticket_messages.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear el Mensaje de Ticket.');
        }
        return redirect()->route('ticket-message.index');
    }

    public function render()
    {
        return view('livewire.ticket-message.create',[
            $this->businessUnits,
            $this->concessions,
        ])->layout('layouts.app');
    }
}

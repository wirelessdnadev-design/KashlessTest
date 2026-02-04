<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Http\Requests\UpdateCustomerRequest;

/**
 * Componente Livewire para editar un cliente existente.
 * No permite cambiar business_unit_id ni el code generado automáticamente.
 * Usa auditoría, transacciones, policies y manejo de errores.
 * @author Ian
 * @version 1.0.0
 */

class Edit extends Component
{
    public Customer $customer;
    public string $full_name        = '';
    public string $email            = '';
    public ?string $phone           = '';
    public ?string $address         = '';
    public string $business_unit_id = '';
    public string $businessUnitName = '';

    public function mount(Customer $customer)
    {
        $this->authorize('update', $customer);
        $this->customer         = $customer;
        $this->full_name        = $customer->full_name;
        $this->email            = $customer->email;
        $this->phone            = $customer->phone;
        $this->address          = $customer->address;
        $this->business_unit_id = $customer->business_unit_id;
        $this->businessUnitName = $customer->businessUnit?->name ?? 'N/A';
    }

    public function rules()
    {
        return (new UpdateCustomerRequest())->rules();
    }

    public function messages()
    {
        return (new UpdateCustomerRequest())->messages();
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {

                $customer = $this->customer->fresh();
                $before   = $customer->toArray();

                $customer->update([
                    'full_name'  => $this->full_name,
                    'email'      => $this->email,
                    'phone'      => $this->phone,
                    'address'    => $this->address,
                    'updated_by' => auth()->id(),
                ]);

                $customer->audit('customers.update', $before, $customer->fresh()->toArray(), true);

                session()->flash('success', 'Cliente actualizado correctamente.');
            });
        } catch (\Throwable $e) {
            if (isset($this->customer))
                $this->customer->audit('customers.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar el cliente.');
        }

        return redirect()->route('customers.index');
    }

    public function render()
    {
        return view('livewire.customers.edit', [
            'businessUnitName' => $this->businessUnitName,
        ])->layout('layouts.app');
    }
}

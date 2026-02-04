<?php

namespace App\Livewire\Customers;

use Livewire\Component;
use App\Models\Customer;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Requests\StoreCustomerRequest;

/**
 * Componente Livewire para crear un nuevo cliente.
 * Permite ingresar datos básicos y asignar una unidad de negocio.
 * Usa StoreCustomerRequest para validar.
 * Guarda auditoría en caso de éxito o error.
 * @package App\Livewire\Customers
 * @author Ian
 * @version 1.0.0
 */

class Create extends Component
{
    public string $full_name = '';
    public string $email     = '';
    public string $phone     = '';
    public string $address   = '';
    public string $code      = '';
    public ?string $business_unit_id = null;

    public function mount()
    {
        $this->authorize('create', Customer::class);
    }

    public function rules()
    {
        return (new StoreCustomerRequest())->rules();
    }

    public function messages()
    {
        return (new StoreCustomerRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $customer = Customer::create([
                    'full_name'        => $this->full_name,
                    'email'            => $this->email,
                    'phone'            => $this->phone,
                    'address'          => $this->address,
                    'business_unit_id' => $this->business_unit_id,
                    'code'             => strtoupper(Str::random(32)),
                    'created_by'       => auth()->id(),
                    'updated_by'       => auth()->id(),
                ]);

                $customer->audit('customers.create', null, $customer->toArray(), true);

                session()->flash('success', 'Cliente creado correctamente!');
                return redirect()->route('customers.index');
            });

        } catch (\Throwable $e) {
            if (isset($customer))
                $customer->audit('customers.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear el cliente.');
        }
    }

    public function render()
    {
        $businessUnits = BusinessUnit::applyScope()
            ->where('is_active', true)
            ->get();

        return view('livewire.customers.create', [
            'businessUnits' => $businessUnits,
        ])->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\FieldRentals;

use App\Models\BusinessUnit;
use App\Traits\ValidatesFieldAvailability;
use Illuminate\Support\Carbon;
use Livewire\Component;
use App\Models\FieldRental;
use App\Models\Customer;
use App\Models\PlayingField;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateFieldRentalRequest;

/**
 * Componente Livewire para editar rentas de canchas.
 * @package App\Livewire\FieldRentals
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2025-12-11
 */

/**
 * Se agrego unidad de negocio y calculo de servicio y precio basado en duracion y tipo de negocio
 * @author Ian Labrada
 * @date 2026-01-21
 * @version 1.0.1
 */
class Edit extends Component
{
    use ValidatesFieldAvailability;

    protected $limitCustomers = 10;

    public $rentalId;
    public $customer_id;
    public $playing_field_id;
    public $service_id;
    public $business_unit_id;
    public $date;
    public $start_time;
    public $end_time;
    public $status;
    public $calculated_price = 0;

    public $businessUnit;
    public $businessUnits = [];
    public $customers = [];
    public $playingFields = [];
    public $availableTimeSlots = [];
    public $showAvailability = false;

    public $availableStatuses = [
        'PENDIENTE'  => 'Pendiente',
        'PROGRAMADO' => 'Programado',
        'COMPLETADO' => 'Completado',
        'CANCELADO'  => 'Cancelado'
    ];

    public $showAvailabilityModal = false;
    public $availabilityFilter = 'all';
    public $timeInterval = 60;

    public string $customerSearch = '';
    public bool $showCustomerDropdown = false;
    public $filteredCustomers = [];

    public function mount($rental)
    {
        $rentalModel = FieldRental::with(['service'])->findOrFail($rental);
        $this->authorize('update', $rentalModel);

        $this->rentalId         = $rentalModel->id;
        $this->customer_id      = $rentalModel->customer_id;
        $this->playing_field_id = $rentalModel->playing_field_id;
        $this->business_unit_id = $rentalModel->business_unit_id;
        $this->service_id       = $rentalModel->service_id;
        $this->date             = $rentalModel->date->format('Y-m-d');
        $this->start_time       = Carbon::parse($rentalModel->start_time)->format('H:i');
        $this->end_time         = Carbon::parse($rentalModel->end_time)->format('H:i');
        $this->status           = $rentalModel->status;

        if ($rentalModel->businessUnit)
            $this->businessUnit = $rentalModel->businessUnit;

        if ($rentalModel->service)
            $this->calculated_price = $rentalModel->service->price;

        if ($this->customer_id) {
            $customer = Customer::find($this->customer_id);
            if ($customer)
                $this->customerSearch = $customer->full_name;
        }

        $this->customers = Customer::where(function($q) {
            $q->where('id', $this->customer_id);
        })
            ->orderBy('full_name')
            ->get();

        $this->playingFields = PlayingField::where(function($q) {
            $q->where('is_active', true)
                ->orWhere('id', $this->playing_field_id);
        })
            ->forUserComplexRelated()
            ->orderBy('name')
            ->get();

        $this->loadBusinessUnits();
    }

    private function loadBusinessUnits()
    {
        if ($this->playing_field_id) {
            $playingField = PlayingField::with('businessUnits')->find($this->playing_field_id);

            if ($playingField && $playingField->businessUnits->isNotEmpty()) {
                $fieldBusinessUnits = $playingField->businessUnits;
                $userBusinessUnitIds = BusinessUnit::applyScope()
                    ->where('is_active', true)
                    ->pluck('id')
                    ->toArray();

                $this->businessUnits = $fieldBusinessUnits->filter(function ($businessUnit) use ($userBusinessUnitIds) {
                    return in_array($businessUnit->id, $userBusinessUnitIds) && $businessUnit->is_active;
                })->values();

                if ($this->businessUnits->count() === 1 && !$this->business_unit_id) {
                    $this->business_unit_id = $this->businessUnits->first()->id;
                    $this->businessUnit = $this->businessUnits->first();
                }
            } else {
                $this->businessUnits = collect();
            }
        }
    }

    public function updatedBusinessUnitId()
    {
        if ($this->business_unit_id) {
            $this->businessUnit = BusinessUnit::with('businessType')->find($this->business_unit_id);
            if ($this->start_time && $this->end_time)
                $this->calculateServiceAndPrice();
        } else {
            $this->businessUnit = null;
            $this->service_id = null;
            $this->calculated_price = 0;
        }
    }

    public function updatedStartTime()
    {
        $this->calculateServiceAndPrice();
    }

    public function updatedEndTime()
    {
        $this->calculateServiceAndPrice();
    }

    private function calculateServiceAndPrice()
    {
        if (!$this->start_time || !$this->end_time || !$this->business_unit_id) {
            $this->service_id       = null;
            $this->calculated_price = 0;
            return;
        }

        $start           = Carbon::parse($this->start_time);
        $end             = Carbon::parse($this->end_time);
        $durationMinutes = $start->diffInMinutes($end);

        if ($durationMinutes <= 0) {
            $this->service_id       = null;
            $this->calculated_price = 0;
            return;
        }

        if (!$this->businessUnit)
            $this->businessUnit = BusinessUnit::with('businessType')->find($this->business_unit_id);

        $businessTypeId     = $this->businessUnit->businessType->id;
        $businessTypeCixId  = system_config('business_type_cix');
        $businessTypeFut7Id = system_config('business_type_fut7');

        $durationMap = [
            30  => 'half_hour',
            60  => 'one_hour',
            90  => 'one_half_hour',
            120 => 'two_hour',
        ];

        if (!isset($durationMap[$durationMinutes])) {
            $this->service_id       = null;
            $this->calculated_price = 0;
            return;
        }

        $durationSuffix = $durationMap[$durationMinutes];

        if ($businessTypeId === $businessTypeCixId) {
            $configKey = "generate_records.field_rentals_{$durationSuffix}_service_school";
        } elseif ($businessTypeId === $businessTypeFut7Id) {
            $configKey = "generate_records.field_rentals_{$durationSuffix}_service_organizer_tournament";
        } else {
            $this->service_id       = null;
            $this->calculated_price = 0;
            return;
        }

        $service = system_config($configKey);

        if ($service) {
            $this->service_id       = $service->id;
            $this->calculated_price = $service->price;
        } else {
            $this->service_id       = null;
            $this->calculated_price = 0;
        }
    }

    private function resetAvailability()
    {
        $this->availableTimeSlots = [];
        $this->showAvailability   = false;
        $this->start_time         = null;
        $this->end_time           = null;
        $this->service_id         = null;
        $this->calculated_price   = 0;
    }

    public function openAvailabilityModal()
    {
        $this->loadAvailableSlots();
        $this->showAvailabilityModal = true;
    }

    public function closeAvailabilityModal()
    {
        $this->showAvailabilityModal = false;
    }

    public function selectTimeSlot($startTime, $endTime)
    {
        $this->start_time            = $startTime;
        $this->end_time              = $endTime;
        $this->showAvailabilityModal = false;

        if ($this->business_unit_id)
            $this->calculateServiceAndPrice();
    }

    public function updatedPlayingFieldId()
    {
        $this->start_time       = null;
        $this->end_time         = null;
        $this->business_unit_id = null;
        $this->businessUnit     = null;
        $this->service_id       = null;
        $this->calculated_price = 0;
        $this->resetAvailability();
        $this->loadBusinessUnits();
    }

    public function updatedDate()
    {
        $this->start_time = null;
        $this->end_time   = null;
        $this->resetAvailability();
    }

    public function setAvailabilityFilter($filter)
    {
        $this->availabilityFilter = $filter;
    }

    public function updatedTimeInterval()
    {
        if ($this->showAvailabilityModal) {
            $this->loadAvailableSlots();
        }
    }

    public function loadAvailableSlots()
    {
        if (!$this->playing_field_id || !$this->date || !$this->business_unit_id) {
            $this->resetAvailability();
            return;
        }

        $slots = $this->getAvailableTimeSlots(
            $this->playing_field_id,
            $this->date,
            $this->timeInterval,
            $this->rentalId,
            'rental'
        );

        $this->availableTimeSlots = $slots;
        $this->showAvailability = true;
    }

    public function updatedCustomerSearch()
    {
        if (strlen($this->customerSearch) >= 2) {
            $this->filteredCustomers = Customer::where(function ($q) {
                $q->where('full_name', 'like', "%{$this->customerSearch}%")
                    ->orWhere('phone', 'like', "%{$this->customerSearch}%")
                    ->orWhere('email', 'like', "%{$this->customerSearch}%");
            })
                ->orderBy('full_name')
                ->limit(20)
                ->get();
            $this->showCustomerDropdown = true;
        } else {
            $this->filteredCustomers    = Customer::orderBy('full_name')->limit($this->limitCustomers)->get();
            $this->showCustomerDropdown = false;
        }
    }

    public function selectCustomer($customerId)
    {
        $customer = Customer::find($customerId);
        if ($customer) {
            $this->customer_id          = $customerId;
            $this->customerSearch       = $customer->full_name;
            $this->showCustomerDropdown = false;
        }
    }

    public function clearCustomer()
    {
        $this->customer_id          = null;
        $this->customerSearch       = '';
        $this->showCustomerDropdown = false;
    }

    public function rules()
    {
        return (new UpdateFieldRentalRequest())->rules();
    }

    public function messages()
    {
        return (new UpdateFieldRentalRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        if (!$this->service_id) {
            session()->flash('error', 'No se pudo determinar el servicio para esta duración');
            return;
        }

        $availability = $this->checkFieldAvailability(
            $this->playing_field_id,
            $this->date,
            $this->start_time,
            $this->end_time,
            $this->rentalId,
            'rental'
        );

        if (!$availability['available']) {
            $conflicts = collect($availability['conflicts'])
                ->map(fn($c) => "{$c['type']}: {$c['time']}")
                ->join(', ');

            session()->flash('error', "Conflicto de horario: {$conflicts}");
            return;
        }

        try {
            DB::transaction(function () {
                $rental = FieldRental::findOrFail($this->rentalId);
                $before = $rental->toArray();

                $rental->update([
                    ...$this->only([
                        'customer_id',
                        'playing_field_id',
                        'business_unit_id',
                        'service_id',
                        'date',
                        'start_time',
                        'end_time',
                        'status'
                    ]),
                    'updated_by' => auth()->id(),
                ]);

                $after = $rental->fresh()->toArray();
                $rental->audit('field_rentals.update', $before, $after, true);
                session()->flash('success', 'Renta actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($rental))
                $rental->audit('field_rentals.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar la renta.');
        }

        return redirect()->route('field-rentals.index');
    }

    public function render()
    {
        return view('livewire.field-rentals.edit')->layout('layouts.app');
    }
}

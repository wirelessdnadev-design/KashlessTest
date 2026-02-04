<?php

namespace App\Livewire\FieldRentals;

use App\Models\BusinessUnit;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\FieldRental;
use App\Models\Customer;
use App\Models\PlayingField;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Traits\ValidatesFieldAvailability;
use App\Http\Requests\StoreFieldRentalRequest;

/**
 * Componente Livewire para crear rentas de canchas.
 * @package App\Livewire\FieldRentals
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2025-12-11
 */

/**
 * Agregando scope de unidad de negocio a las consultas de BusinessUnit
 * y tambien filtrar por unidad de la cancha seleccionada, asi como service_id
 * y businessUnit en el create.
 * @author Ian Labrada
 * @version 1.0.1
 * @date 2026-01-21
 */

/**
 * se agrego a la funcion loadAvailableSlots el filtrado los intervalos disponibles
 * segun los servicios configurados para el tipo de negocio de la unidad seleccionada
 * tomando el primer intervalo encontrado como valor por defecto en timeInterval
 * @author Ian Labrada
 * @version 1.0.2
 * @date 2026-01-28
 */
class Create extends Component
{
    use ValidatesFieldAvailability;

    protected $limitCustomers = 10;
    public $customer_id;
    public $playing_field_id;
    public $service_id;
    public $business_unit_id;
    public $date;
    public $start_time;
    public $end_time;
    public $status = 'PENDIENTE';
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
    public $timeInterval;

    public string $customerSearch = '';
    public bool $showCustomerDropdown = false;
    public $filteredCustomers = [];

    public function mount()
    {
        $this->authorize('create', FieldRental::class);

        $this->customers = Customer::orderBy('full_name')->limit($this->limitCustomers)->get();

        $this->playingFields = PlayingField::where('is_active', true)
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
                $fieldBusinessUnits  = $playingField->businessUnits;
                $userBusinessUnitIds = BusinessUnit::applyScope()
                    ->where('is_active', true)
                    ->pluck('id')
                    ->toArray();
                $this->businessUnits = $fieldBusinessUnits->filter(function ($businessUnit) use ($userBusinessUnitIds) {
                    return in_array($businessUnit->id, $userBusinessUnitIds) && $businessUnit->is_active;
                })->values();
                if ($this->businessUnits->count() === 1) {
                    $this->business_unit_id = $this->businessUnits->first()->id;
                    $this->businessUnit     = $this->businessUnits->first();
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
            $this->businessUnit     = null;
            $this->service_id       = null;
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
            $this->service_id = null;
            $this->calculated_price = 0;
            return;
        }

        $start           = Carbon::parse($this->start_time);
        $end             = Carbon::parse($this->end_time);
        $durationMinutes = $start->diffInMinutes($end);

        if ($durationMinutes <= 0) {
            $this->service_id = null;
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
            $this->service_id = null;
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

    public function loadAvailableSlots()
    {
        if (!$this->playing_field_id || !$this->date || !$this->business_unit_id) {
            $this->resetAvailability();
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

        $validDurations = [];

        foreach ($durationMap as $minutes => $suffix) {
            if ($businessTypeId === $businessTypeCixId) {
                $configKey = "generate_records.field_rentals_{$suffix}_service_school";
            } elseif ($businessTypeId === $businessTypeFut7Id) {
                $configKey = "generate_records.field_rentals_{$suffix}_service_organizer_tournament";
            } else {
                continue;
            }

            $service = system_config($configKey);

            if ($service !== null)
                $validDurations[] = $minutes;
        }

        if (empty($validDurations)) {
            $this->availableTimeSlots = ['available_slots' => []];
            $this->showAvailability = true;
            return;
        }

        if (!$this->timeInterval || !in_array((int)$this->timeInterval, $validDurations, true))
            $this->timeInterval = $validDurations[0];

        $slots = $this->getAvailableTimeSlots(
            $this->playing_field_id,
            $this->date,
            $this->timeInterval
        );

        if (isset($slots['available_slots'])) {
            $slots['available_slots'] = collect($slots['available_slots'])->filter(function($slot) use ($businessTypeId, $businessTypeCixId, $businessTypeFut7Id) {
                $durationMap = [
                    30  => 'half_hour',
                    60  => 'one_hour',
                    90  => 'one_half_hour',
                    120 => 'two_hour',
                ];

                $duration = $slot['duration_minutes'];
                if (!isset($durationMap[$duration])) return false;

                $suffix = $durationMap[$duration];

                if ($businessTypeId === $businessTypeCixId) {
                    $configKey = "generate_records.field_rentals_{$suffix}_service_school";
                } elseif ($businessTypeId === $businessTypeFut7Id) {
                    $configKey = "generate_records.field_rentals_{$suffix}_service_organizer_tournament";
                } else {
                    return false;
                }

                return system_config($configKey) !== null;
            })->values()->toArray();
        }

        $this->availableTimeSlots = $slots;
        $this->showAvailability = true;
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
        $this->start_time = $startTime;
        $this->end_time   = $endTime;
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
        if ($this->showAvailabilityModal)
            $this->loadAvailableSlots();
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
            $this->filteredCustomers = Customer::orderBy('full_name')->limit($this->limitCustomers)->get();
            $this->showCustomerDropdown = false;
        }
    }

    public function selectCustomer($customerId)
    {
        $customer = Customer::find($customerId);
        if ($customer) {
            $this->customer_id = $customerId;
            $this->customerSearch = $customer->full_name;
            $this->showCustomerDropdown = false;
        }
    }

    public function clearCustomer()
    {
        $this->customer_id = null;
        $this->customerSearch = '';
        $this->showCustomerDropdown = false;
    }

    public function rules()
    {
        return (new StoreFieldRentalRequest())->rules();
    }

    public function messages()
    {
        return (new StoreFieldRentalRequest())->messages();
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
            $this->end_time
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
                $rental = FieldRental::create([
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
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $rental->audit('field_rentals.create', null, $rental->toArray(), true);
                session()->flash('success', 'Renta de cancha creada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($rental))
                $rental->audit('field_rentals.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear la renta.');
        }

        return redirect()->route('field-rentals.index');
    }

    public function render()
    {
        return view('livewire.field-rentals.create')->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\Kids;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Kid;
use App\Models\KidDocument;
use App\Models\KidMedicalInfo;
use App\Models\Customer;
use App\Models\BusinessUnit;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreKidRequest;

/**
 * Componente Livewire para crear un nuevo niño.
 * Permite ingresar datos básicos, información médica, documentos y asignar cliente, grupo y unidad de negocio.
 * Para tipo ALUMNO, los documentos e información médica son requeridos.
 * Para tipo JUGADOR, son opcionales.
 * Guarda auditoría en caso de éxito o error.
 *
 * @package App\Livewire\Kids
 * @author Ian
 * @version 1.0.0
 * @since 2025-12-04
 */

/**
 * Agregando scope de unidad de negocio a las consultas de BusinessUnit y Group
 * para que solo se muestren las unidades y grupos relacionados con la unidad de negocio del usuario autenticado.
 * @author Ian Labrada
 * @version 1.0.1
 * @date 2024-12-09
 */

class Create extends Component
{
    use WithFileUploads;

    public int $currentStep = 1;
    public int $totalSteps = 4;
    public string $full_name = '';
    public string $birth_place = '';
    public string $birth_date = '';
    public string $age = '';
    public string $gender = '';
    public ?string $group = null;
    public ?string $business_unit_id = null;
    public string $relationship = '';
    public string $emergency_phone = '';
    public string $type = '';
    public ?string $customer_id = null;
    public bool $is_active = true;
    public bool $bone_injury = false;
    public string $bone_injury_detail = '';
    public bool $muscle_injury = false;
    public string $muscle_injury_detail = '';
    public bool $has_allergy = false;
    public string $allergy_detail = '';
    public string $blood_type = '';
    public string $height_cm = '';
    public string $weight_kg = '';

    public $birth_certificate_file;
    public $curp_or_school_id_file;
    public $photos_file;
    public $medical_certificate_file;

    public string $customerSearch = '';
    public bool $showCustomerDropdown = false;
    public $filteredCustomers = [];

    public function mount()
    {
        $this->authorize('create', Kid::class);
    }

    public function rules()
    {
        $request = new StoreKidRequest();
        $request->setType($this->type);
        $request->setStep($this->currentStep);
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreKidRequest())->messages();
    }

    public function updatedBirthDate()
    {
        if ($this->birth_date) {
            try {
                $birthDate = new \DateTime($this->birth_date);
                $today = new \DateTime();
                $age = $today->diff($birthDate)->y;
                $this->age = (string) $age;
            } catch (\Exception $e) {
                $this->age = '';
            }
        }
    }

    public function nextStep()
    {
        $this->validate();

        if ($this->type === 'JUGADOR' && $this->currentStep === 2) {
            $this->save();
            return;
        }

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function save()
    {
        $request = new StoreKidRequest();
        $request->setType($this->type);
        $this->validate($request->rules());

        try {
            DB::transaction(function () {
                $kid = Kid::create([
                    ...$this->only(['customer_id', 'full_name', 'birth_place','birth_date',
                        'age','gender', 'group', 'business_unit_id', 'relationship',
                        'emergency_phone', 'type', 'is_active']),
                    'created_by'        => auth()->id(),
                    'updated_by'        => auth()->id(),
                ]);

                if ($this->type === 'ALUMNO' || $this->height_cm || $this->weight_kg) {
                    KidMedicalInfo::create([
                        ...$this->only(['bone_injury', 'muscle_injury', 'has_allergy',
                            'blood_type', 'height_cm', 'weight_kg']),
                          'kid_id'                => $kid->id,
                          'bone_injury_detail'    => $this->bone_injury ? $this->bone_injury_detail : null,
                          'muscle_injury_detail'  => $this->muscle_injury ? $this->muscle_injury_detail : null,
                          'allergy_detail'        => $this->has_allergy ? $this->allergy_detail : null,
                          'created_by'            => auth()->id(),
                          'updated_by'            => auth()->id(),
                    ]);
                    $arrayMedicalInfo = KidMedicalInfo::where('kid_id', $kid->id)->first()->toArray();
                }

                if ($this->type === 'ALUMNO' || $this->birth_certificate_file || $this->curp_or_school_id_file ||
                    $this->photos_file || $this->medical_certificate_file) {

                    $documents = [];

                    if ($this->birth_certificate_file) {
                        $documents['birth_certificate_url'] = $this->birth_certificate_file->store('kids/documents', 'public');
                    }
                    if ($this->curp_or_school_id_file) {
                        $documents['curp_or_school_id_url'] = $this->curp_or_school_id_file->store('kids/documents', 'public');
                    }
                    if ($this->photos_file) {
                        $documents['photos_url'] = $this->photos_file->store('kids/photos', 'public');
                    }
                    if ($this->medical_certificate_file) {
                        $documents['medical_certificate_url'] = $this->medical_certificate_file->store('kids/documents', 'public');
                    }

                    if (!empty($documents)) {
                        KidDocument::create(array_merge($documents, [
                            'kid_id'        => $kid->id,
                            'created_by'    => auth()->id(),
                            'updated_by'    => auth()->id(),
                        ]));
                        $arrayDocuments = KidDocument::where('kid_id', $kid->id)->first()->toArray();
                    }
                }

                $arrayKid = [$kid->toArray(),$arrayMedicalInfo ?? [], $arrayDocuments ?? []];
                $kid->audit('kids.create', null, $arrayKid, true);

                session()->flash('success', 'Niño creado correctamente!');
                return redirect()->route('kids.index');
            });

        } catch (\Throwable $e) {
            if (isset($kid))
                $kid->audit('kids.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear el niño.');
        }
    }

    public function render()
    {
        $businessUnits = BusinessUnit::applyScope()
            ->where('is_active', true)
            ->get();

        $groups = Group::where('is_active', true)
            ->whereHas('category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('full_name')->get();

        return view('livewire.kids.create', [
            'businessUnits' => $businessUnits,
            'groups'        => $groups,
            'customers'     => $customers,
        ])->layout('layouts.app');
    }

    public function updatedCustomerSearch()
    {
        if (strlen($this->customerSearch) >= 2) {
            $search = strtolower($this->customerSearch);
            $this->filteredCustomers = Customer::where(function($q) use ($search) {
                $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$search}%"]);
            })
                ->orderBy('full_name')
                ->limit(20)
                ->get();
            $this->showCustomerDropdown = true;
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
}

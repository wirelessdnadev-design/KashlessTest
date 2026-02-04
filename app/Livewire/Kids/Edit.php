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
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateKidRequest;

/**
 * Componente Livewire para editar un niño existente.
 * Permite actualizar datos básicos, información médica, documentos y asignación.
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
class Edit extends Component
{
    use WithFileUploads;

    public Kid $kid;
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
    public $existing_birth_certificate = null;
    public $existing_curp_or_school_id = null;
    public $existing_photos = null;
    public $existing_medical_certificate = null;
    public string $customerSearch = '';
    public bool $showCustomerDropdown = false;
    public $filteredCustomers = [];

    public function mount(Kid $kid)
    {
        $this->authorize('update', $kid);

        $this->kid = $kid;

        $this->full_name = $kid->full_name;
        $this->birth_place = $kid->birth_place;
        $this->birth_date = $kid->birth_date->format('Y-m-d');
        $this->age = (string) $kid->age;
        $this->gender = $kid->gender;
        $this->group = $kid->group;
        $this->business_unit_id = $kid->business_unit_id;
        $this->relationship = $kid->relationship;
        $this->emergency_phone = $kid->emergency_phone;
        $this->type = $kid->type;
        $this->customer_id = $kid->customer_id;
        $this->is_active = $kid->is_active;

        if ($kid->medicalInfo) {
            $this->bone_injury = $kid->medicalInfo->bone_injury;
            $this->bone_injury_detail = $kid->medicalInfo->bone_injury_detail ?? '';
            $this->muscle_injury = $kid->medicalInfo->muscle_injury;
            $this->muscle_injury_detail = $kid->medicalInfo->muscle_injury_detail ?? '';
            $this->has_allergy = $kid->medicalInfo->has_allergy;
            $this->allergy_detail = $kid->medicalInfo->allergy_detail ?? '';
            $this->blood_type = $kid->medicalInfo->blood_type ?? '';
            $this->height_cm = (string) $kid->medicalInfo->height_cm;
            $this->weight_kg = (string) $kid->medicalInfo->weight_kg;
        }

        if ($kid->documents) {
            $this->existing_birth_certificate = $kid->documents->birth_certificate_url;
            $this->existing_curp_or_school_id = $kid->documents->curp_or_school_id_url;
            $this->existing_photos = $kid->documents->photos_url;
            $this->existing_medical_certificate = $kid->documents->medical_certificate_url;
        }

        $this->customerSearch = $kid->customer->full_name ?? '';
    }

    public function rules()
    {
        $request = new UpdateKidRequest();
        $request->setType($this->type);
        $request->setStep($this->currentStep);
        $request->setKidId($this->kid->id);
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateKidRequest())->messages();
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
            $this->update();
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

    public function update()
    {
        $request = new UpdateKidRequest();
        $request->setType($this->type);
        $request->setKidId($this->kid->id);
        $this->validate($request->rules());

        try {
            DB::transaction(function () {
                $oldData = [
                    'kid' => $this->kid->toArray(),
                    'medical_info' => $this->kid->medicalInfo?->toArray(),
                    'documents' => $this->kid->documents?->toArray(),
                ];

                $this->kid->update([
                    ...$this->only(['customer_id', 'full_name', 'birth_place','birth_date',
                        'age','gender', 'business_unit_id', 'relationship',
                        'emergency_phone', 'type', 'is_active']),
                    'updated_by' => auth()->id(),
                ]);

                if ($this->type === 'ALUMNO' || $this->height_cm || $this->weight_kg) {
                    $medicalData = [
                        ...$this->only(['bone_injury', 'muscle_injury', 'has_allergy',
                            'blood_type', 'height_cm', 'weight_kg','group']),
                        'bone_injury_detail'    => $this->bone_injury ? $this->bone_injury_detail : null,
                        'muscle_injury_detail'  => $this->muscle_injury ? $this->muscle_injury_detail : null,
                        'allergy_detail'        => $this->has_allergy ? $this->allergy_detail : null,
                        'updated_by'            => auth()->id(),
                    ];

                    if ($this->kid->medicalInfo) {
                        $this->kid->medicalInfo->update($medicalData);
                    } else {
                        KidMedicalInfo::create(array_merge($medicalData, [
                            'kid_id' => $this->kid->id,
                            'created_by' => auth()->id(),
                        ]));
                    }
                }

                $documents = [];

                if ($this->birth_certificate_file) {
                    if ($this->existing_birth_certificate) {
                        Storage::disk('public')->delete($this->existing_birth_certificate);
                    }
                    $documents['birth_certificate_url'] = $this->birth_certificate_file->store('kids/documents', 'public');
                }

                if ($this->curp_or_school_id_file) {
                    if ($this->existing_curp_or_school_id) {
                        Storage::disk('public')->delete($this->existing_curp_or_school_id);
                    }
                    $documents['curp_or_school_id_url'] = $this->curp_or_school_id_file->store('kids/documents', 'public');
                }

                if ($this->photos_file) {
                    if ($this->existing_photos) {
                        Storage::disk('public')->delete($this->existing_photos);
                    }
                    $documents['photos_url'] = $this->photos_file->store('kids/photos', 'public');
                }

                if ($this->medical_certificate_file) {
                    if ($this->existing_medical_certificate) {
                        Storage::disk('public')->delete($this->existing_medical_certificate);
                    }
                    $documents['medical_certificate_url'] = $this->medical_certificate_file->store('kids/documents', 'public');
                }

                if (!empty($documents)) {
                    if ($this->kid->documents) {
                        $this->kid->documents->update(array_merge($documents, [
                            'updated_by' => auth()->id(),
                        ]));
                    } else {
                        KidDocument::create(array_merge($documents, [
                            'kid_id' => $this->kid->id,
                            'created_by' => auth()->id(),
                            'updated_by' => auth()->id(),
                        ]));
                    }
                }

                $newData = [
                    'kid' => $this->kid->fresh()->toArray(),
                    'medical_info' => $this->kid->medicalInfo?->toArray(),
                    'documents' => $this->kid->documents?->toArray(),
                ];

                $this->kid->audit('kids.update', $oldData, $newData, true);

                session()->flash('success', 'Niño actualizado correctamente!');
                return $this->redirect(route('kids.index'), navigate: true);
            });

        } catch (\Throwable $e) {
            if (isset($this->kid))
                $this->kid->audit('kids.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar el niño');
        }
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

    public function removeDocument($documentType)
    {
        $this->authorize('update', $this->kid);

        try {
            if ($this->kid->documents) {
                $field = $documentType . '_url';
                $filePath = $this->kid->documents->$field;

                if ($filePath && Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }

                $this->kid->documents->update([
                    $field => null,
                    'updated_by' => auth()->id(),
                ]);

                $existingField = 'existing_' . $documentType;
                $this->$existingField = null;

                session()->flash('success', 'Documento eliminado correctamente.');
            }
        } catch (\Throwable $e) {
            session()->flash('error', 'Error al eliminar el documento.');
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

        return view('livewire.kids.edit', [
            'businessUnits' => $businessUnits,
            'groups'        => $groups,
            'customers'     => $customers,
        ])->layout('layouts.app');
    }
}

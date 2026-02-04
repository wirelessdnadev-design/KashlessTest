<?php

namespace App\Livewire\StudentsGenerateRecords;

use App\Http\Requests\GenerateRecordsRequest;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Kid;
use App\Models\StudentReinscription;
use App\Models\StudentMonthly;
use App\Models\Credential;
use Illuminate\Support\Facades\DB;

/**
 * Componente para generar automáticamente reinscripciones, mensualidades y credenciales
 * para alumnos activos de tipo ALUMNO
 * Los precios vienen de los servicios correspondientes
 *
 * @package App\Livewire\StudentsGenerateRecords
 * @author Ian
 * @version 1.0.0
 */

/**
 * Agregando paginacion asi como busqueda por nombre de alumno y telefono de emergencias
 * y busqueda por nombre o numero celular del tutor y seleccion masiva de alumnos
 * @author Ian Labrada
 * @version 1.1.0
 * @date 2026-01-19
 */

class GenerateRecords extends Component
{
    use WithPagination;

    public $selectedStudents = [];
    public $selectAll = false;
    public $selectAllPages = false;
    public $generateReinscriptions = false;
    public $generateMonthlies = false;
    public $generateCredentials = false;
    public $reinscriptionService;
    public $monthlyService;
    public $credentialService;
    public $reinscriptionYear;
    public $reinscriptionExpiresAt;
    public $monthlyPeriod;
    public $monthlyExpiresAt;
    public $credentialYear;
    public $credentialExpiresAt;
    public $showModal = false;
    public $search = '';
    public $perPage = 20;

    public function mount()
    {
        $this->authorize('create', StudentReinscription::class);

        $this->reinscriptionService   = system_config('generate_records.reinscription_service');
        $this->monthlyService         = system_config('generate_records.monthly_service');
        $this->credentialService      = system_config('generate_records.credential_service');

        $this->reinscriptionYear      = now()->year;
        $this->reinscriptionExpiresAt = now()->endOfYear()->format('Y-m-d');

        $this->monthlyPeriod          = now()->format('Y-m');
        $this->monthlyExpiresAt       = now()->endOfMonth()->format('Y-m-d');

        $this->credentialYear         = now()->year;
        $this->credentialExpiresAt    = now()->endOfYear()->format('Y-m-d');
    }

    public function getStudentsProperty()
    {
        $search = $this->search;

        return Kid::with(['customer', 'groupRelation', 'businessUnit'])
            ->forUserComplexRelated()
            ->where('type', 'ALUMNO')
            ->where('is_active', true)
            ->where(function ($q) use ($search) {
                if ($search) {
                    $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                        ->orWhere('emergency_phone', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($query) use ($search) {
                            $query->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$search}%"]);
                        });
                }
            })
            ->paginate($this->perPage);
    }

    public function getTotalStudentsProperty()
    {
        $search = $this->search;

        return Kid::forUserComplexRelated()
            ->where('type', 'ALUMNO')
            ->where('is_active', true)
            ->where(function ($q) use ($search) {
                if ($search) {
                    $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                        ->orWhere('emergency_phone', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($query) use ($search) {
                            $query->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$search}%"]);
                        });
                }
            })
            ->count();
    }

    public function getCurrentPageIdsProperty()
    {
        return $this->students->pluck('id')->toArray();
    }

    public function updatedSearch()
    {
        $this->resetPage();
        $this->selectedStudents = [];
        $this->selectAll = false;
        $this->selectAllPages = false;
    }

    public function updatedPerPage()
    {
        $this->resetPage();
        $this->selectAll = false;
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $search = $this->search;

            $this->selectedStudents = Kid::forUserComplexRelated()
                ->where('type', 'ALUMNO')
                ->where('is_active', true)
                ->where(function ($q) use ($search) {
                    if ($search) {
                        $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                            ->orWhere('emergency_phone', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($query) use ($search) {
                                $query->whereRaw('LOWER(full_name) LIKE ?', ["%{$search}%"])
                                    ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$search}%"]);
                            });
                    }
                })
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedStudents = [];
            $this->selectAllPages = false;
        }
    }

    public function updatedSelectedStudents()
    {
        if (count($this->selectedStudents) === $this->totalStudents) {
            $this->selectAll = true;
        } else {
            $this->selectAll = false;
        }
    }

    public function deselectAllStudents()
    {
        $this->selectAllPages = false;
        $this->selectAll = false;
        $this->selectedStudents = [];
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function rules()
    {
        return (new GenerateRecordsRequest())->rules();
    }

    public function messages()
    {
        return (new GenerateRecordsRequest())->messages();
    }

    public function generate()
    {
        $this->validate();

        if (!$this->generateReinscriptions && !$this->generateMonthlies && !$this->generateCredentials) {
            session()->flash('error', 'Debes seleccionar al menos un tipo de registro a generar.');
            return;
        }

        if ($this->generateReinscriptions && !$this->reinscriptionService) {
            session()->flash('error', 'No se encontró el servicio de reinscripción activo.');
            return;
        }

        if ($this->generateMonthlies && !$this->monthlyService) {
            session()->flash('error', 'No se encontró el servicio de mensualidad activo.');
            return;
        }

        if ($this->generateCredentials && !$this->credentialService) {
            session()->flash('error', 'No se encontró el servicio de credencial activo.');
            return;
        }

        try {
            DB::transaction(function () {
                $createdCount = [
                    'reinscriptions' => 0,
                    'monthlies' => 0,
                    'credentials' => 0,
                ];

                foreach ($this->selectedStudents as $kidId) {
                    $kid = Kid::find($kidId);

                    if (!$kid) continue;

                    if ($this->generateReinscriptions) {
                        $exists = StudentReinscription::where('kid_id', $kidId)
                            ->where('year', $this->reinscriptionYear)
                            ->exists();

                        if (!$exists) {
                            StudentReinscription::create([
                                'kid_id'     => $kidId,
                                'amount'     => $this->reinscriptionService->price,
                                'year'       => $this->reinscriptionYear,
                                'status'     => 'PENDIENTE',
                                'expires_at' => $this->reinscriptionExpiresAt,
                                'created_by' => auth()->id(),
                                'updated_by' => auth()->id(),
                            ]);
                            $createdCount['reinscriptions']++;
                        }
                    }

                    if ($this->generateMonthlies) {
                        $exists = StudentMonthly::where('kid_id', $kidId)
                            ->where('period', $this->monthlyPeriod)
                            ->exists();

                        if (!$exists && $kid->group) {
                            StudentMonthly::create([
                                'kid_id'     => $kidId,
                                'group_id'   => $kid->group,
                                'amount'     => $this->monthlyService->price,
                                'period'     => $this->monthlyPeriod,
                                'status'     => 'PENDIENTE',
                                'expires_at' => $this->monthlyExpiresAt,
                                'created_by' => auth()->id(),
                                'updated_by' => auth()->id(),
                            ]);
                            $createdCount['monthlies']++;
                        }
                    }

                    if ($this->generateCredentials) {
                        $exists = Credential::where('kid_id', $kidId)
                            ->where('year', $this->credentialYear)
                            ->exists();

                        if (!$exists) {
                            Credential::create([
                                'kid_id'     => $kidId,
                                'amount'     => $this->credentialService->price,
                                'year'       => $this->credentialYear,
                                'status'     => 'PENDIENTE',
                                'expires_at' => $this->credentialExpiresAt,
                                'created_by' => auth()->id(),
                                'updated_by' => auth()->id(),
                            ]);
                            $createdCount['credentials']++;
                        }
                    }
                }

                $messages = [];
                if ($createdCount['reinscriptions'] > 0)
                    $messages[] = "{$createdCount['reinscriptions']} reinscripciones";
                if ($createdCount['monthlies'] > 0)
                    $messages[] = "{$createdCount['monthlies']} mensualidades";
                if ($createdCount['credentials'] > 0)
                    $messages[] = "{$createdCount['credentials']} credenciales";

                if (!empty($this->selectedStudents)) {
                    $firstKid = Kid::find($this->selectedStudents[0]);
                    $firstKid?->audit('generate-records.success', null, [
                        'action'         => 'generate_mass_records',
                        'students_count' => count($this->selectedStudents),
                        'created'        => $createdCount,
                    ], true);
                }
                session()->flash('success', 'Se generaron exitosamente: ' . implode(', ', $messages));
                $this->closeModal();

                $this->selectedStudents = [];
                $this->selectAll        = false;
                $this->selectAllPages   = false;
            });

        } catch (\Throwable $e) {
            if (!empty($this->selectedStudents)) {
                $firstKid = Kid::find($this->selectedStudents[0]);
                $firstKid?->audit('generate-records.error', null, [
                    'action'         => 'generate_mass_records',
                    'students_count' => count($this->selectedStudents),
                ], false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al generar los registros: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.students-generate-records.generate-records')->layout('layouts.app');
    }
}

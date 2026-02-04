<?php

namespace App\Livewire\StudentsInscriptions;

use App\Http\Requests\StoreStudentInscriptionRequest;
use Livewire\Component;
use App\Models\StudentInscription;
use App\Models\Kid;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Componente para crear inscripciones de alumnos
 * @package App\Livewire\StudentsInscriptions
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-22
 */
class Create extends Component
{
    protected $limitKids      = 10;
    protected $limitCustomers = 10;

    public $kid_id;
    public $enrolled_at;
    public $amount;
    public $status = 'PENDIENTE';
    public $kids   = [];
    public $availableStatuses = [
        'PENDIENTE' => 'Pendiente',
        'PAGADO'    => 'Pagado',
    ];

    public string $kidSearch     = '';
    public bool $showKidDropdown = false;
    public $filteredKids         = [];

    public function mount()
    {
        $this->authorize('create', StudentInscription::class);

        $this->enrolled_at = date('Y-m-d');

        $inscriptionService = system_config('generate_records.inscription_service');

        if (!$inscriptionService) {
            session()->flash('error', 'No se ha configurado el servicio de inscripción. Contacta al administrador.');
            return redirect()->route('students-inscriptions.index');
        }

        $this->amount = $inscriptionService->price;

        $this->kids = Kid::forUserComplexRelated()
            ->where('type', 'ALUMNO')
            ->where('is_active', true)
            ->orderBy('full_name')
            ->limit($this->limitKids)
            ->get();
    }

    public function updatedKidSearch()
    {
        if (strlen($this->kidSearch) >= 2) {
            $this->filteredKids = Kid::forUserComplexRelated()
                ->where('type', 'ALUMNO')
                ->where('is_active', true)
                ->where(function($q) {
                    $q->where('full_name', 'like', "%{$this->kidSearch}%")
                        ->orWhereHas('customer', function($query) {
                            $query->where('full_name', 'like', "%{$this->kidSearch}%");
                        });
                })
                ->orderBy('created_at', 'desc')
                ->limit($this->limitCustomers)
                ->get();
            $this->showKidDropdown = true;
        } else {
            $this->filteredKids = Kid::forUserComplexRelated()
                ->where('type', 'ALUMNO')
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->limit($this->limitKids)
                ->get();
            $this->showKidDropdown = false;
        }
    }

    public function selectKid($kidId)
    {
        $kid = Kid::find($kidId);
        if ($kid) {
            $this->kid_id = $kidId;
            $this->kidSearch = $kid->full_name;
            $this->showKidDropdown = false;
        }
    }

    public function clearKid()
    {
        $this->kid_id = null;
        $this->kidSearch = '';
        $this->showKidDropdown = false;
    }

    public function rules()
    {
        $request = new StoreStudentInscriptionRequest();
        $request->merge([
            'kid_id' => $this->kid_id,
        ]);

        return $request->rules();
    }

    public function messages()
    {
        return (new StoreStudentInscriptionRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $inscription = StudentInscription::create([
                    ...$this->only(['kid_id']),
                    'enrolled_at' => now()->format('Y-m-d'),
                    'amount' => $this->amount,
                    'status' => 'PENDIENTE',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $inscription->audit('students_inscriptions.create', null, $inscription->toArray(), true);
                session()->flash('success', 'Inscripción creada correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($inscription))
                $inscription->audit('students_inscriptions.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear la inscripción.');
        }

        return redirect()->route('students-inscriptions.index');
    }

    public function render()
    {
        return view('livewire.students-inscriptions.create')->layout('layouts.app');
    }
}

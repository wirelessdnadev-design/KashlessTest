<?php

namespace App\Livewire\TournamentMatches;

use App\Http\Requests\StoreTeamFineRequest;
use App\Models\Service;
use App\Models\TeamFine;
use Livewire\Component;
use App\Models\TournamentMatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para marcar un equipo como no presentado en un partido de torneo
 * y generear una multa correspondiente en estado "PENDIENTE" para su pago.
 *
 * @package App\Livewire\TournamentMatches
 * @author Julio Flores
 * @version 1.0.0
 * @date 2026-01-19
 */
class MarkTeamNoShow extends Component
{
    public TournamentMatch $match;

    public ?string $selectedTeamId = null;
    public bool $showModal = false;

    public $fineServices = [];
    public ?string $selectedFineService = null;
    public ?Service $fineService = null;

    public function rules()
    {
        return (new StoreTeamFineRequest())->rules();
    }

    public function messages()
    {
        return (new StoreTeamFineRequest())->messages();
    }

    public function mount(TournamentMatch $match)
    {
        $this->match = $match;
        $this->loadFineServices();
    }

    public function loadFineServices(): void
    {
        $this->fineServices = [];

        $fineServiceKeys = [
            'generate_records.team_fine_service_organizer_tournament',
            'generate_records.team_fine_service_school',
        ];

        foreach ($fineServiceKeys as $key) {
            $service = system_config($key);

            if (!$service instanceof \App\Models\Service) {
                continue;
            }
            $isVisible = Service::query()
                ->where('id', $service->id)
                ->applyServiceScope()
                ->exists();

            if ($isVisible) {
                $this->fineServices[] = $service;
            }
        }
    }


    public function updatedSelectedFineService($value)
    {
        $this->fineService = collect($this->fineServices)
            ->firstWhere('id', $value);
    }


    public function openModal()
    {
        $this->resetValidation();
        $this->selectedTeamId = null;
        $this->fineService = null;
        $this->selectedFineService = null;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function confirmNoShow()
    {
        $this->validate();

        $service = $this->fineService;

        if (!$service) {
            flash('error', 'Servicio de multa inválido.');
            return;
        }

        DB::transaction(function () use ($service) {

            $exists = TeamFine::where('tournament_match_id', $this->match->id)
                ->where('team_id', $this->selectedTeamId)
                ->exists();

            if ($exists) {
                flash('Este equipo ya tiene una multa registrada.', 'error');
                return;
            }

            $fine = TeamFine::create([
                'tournament_match_id' => $this->match->id,
                'team_id'             => $this->selectedTeamId,
                'amount'              => $service->price,
                'status'              => 'PENDIENTE',
                'created_by'          => Auth::id(),
                'updated_by'          => Auth::id(),
            ]);

            $after = $fine->toArray();
            $fine->audit('team_match_fines.create', null, $after, true);
            flash('Multa registrada correctamente.', 'success');
        });

        $this->closeModal();

    }


    public function render()
    {
        return view('livewire.tournament-matches.mark-team-no-show');
    }
}

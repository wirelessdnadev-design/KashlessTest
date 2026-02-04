<?php

namespace App\Livewire\Teams;

use App\Models\SystemConfiguration;
use App\Models\Teams;
use App\Models\TeamPlayer;
use App\Models\Kid;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Componente Livewire para gestionar jugadores en un equipo
 * Se permite agregar y eliminar jugadores del equipo con los permisos adecuados,
 * ademas de generar la auditoria correspondiente.
 * Y solo se puede registrar jugadores de acuerdo a la unidad de negocio del equipo, si es FUT 7 solo
 * se pueden registrar customers(clientes adultos) si es CIX solo kids(niños de tipo jugador).
 *
 * @package App\Livewire\Teams
 * @author Julio Flores
 * @version 1.0.0
 * @date 19/12/2025
 */
class ManagePlayers extends Component
{
    use WithPagination;

    public Teams $team;
    public $searchPlayer = '';
    public $playerType = '';
    public $showSearchModal = false;

    public $confirmingRemove = false;
    public $playerToRemove = null;

    protected $perPage = 10;

    public function mount(Teams $team)
    {
        $this->authorize('update', $team);
        $this->team = $team;
        $this->playerType = $this->getPlayerType();
    }

    protected function getPlayerType()
    {
        $businessTypeId = $this->team->businessUnit->business_type_id;

        $businessConfig = SystemConfiguration::where('type', 'business_type')
            ->where('value', $businessTypeId)
            ->first();

        if (!$businessConfig) {
            return 'kids';
        }
        $baseKey = $businessConfig->key;
        $playerTypeConfig = SystemConfiguration::where('key', "{$baseKey}_player_type")->first();

        return $playerTypeConfig?->value ?? 'kids';
    }

    public function openAddPlayerModal()
    {
        $this->searchPlayer = '';
        $this->showSearchModal = true;
    }

    public function addPlayer($playerId)
    {
        try {
            DB::transaction(function () use ($playerId) {
                $exists = TeamPlayer::where('team_id', $this->team->id)
                    ->where(function($q) use ($playerId) {
                        if ($this->playerType === 'kids') {
                            $q->where('player_cix_id', $playerId);
                        } else {
                            $q->where('player_fut_id', $playerId);
                        }
                    })
                    ->exists();

                if ($exists) {
                    session()->flash('error', 'Este jugador ya está en el equipo.');
                    return;
                }

                $teamPlayer = TeamPlayer::create([
                    'team_id' => $this->team->id,
                    'player_cix_id' => $this->playerType === 'kids' ? $playerId : null,
                    'player_fut_id' => $this->playerType === 'customers' ? $playerId : null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $after = $teamPlayer->toArray();
                $teamPlayer->audit('team_players.add', null, $after, true);

                session()->flash('success', 'Jugador agregado exitosamente.');
            });

            $this->showSearchModal = false;
            $this->searchPlayer = '';

        } catch (\Throwable $e) {
            if(isset($teamPlayer))
                $teamPlayer->audit('team_players.add', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al agregar jugador');
        }
    }

    public function confirmRemove($teamPlayerId)
    {
        $this->playerToRemove = TeamPlayer::with(['playerCix', 'playerFut'])->find($teamPlayerId);
        $this->confirmingRemove = true;
    }

    public function removePlayer()
    {
        if (!$this->playerToRemove) {
            $this->confirmingRemove = false;
            return;
        }

        try {
            DB::transaction(function () {
                $before = $this->playerToRemove->toArray();

                $this->playerToRemove->delete();

                $this->team->audit('team_players.remove', $before, null, true);

                session()->flash('success', 'Jugador eliminado del equipo exitosamente.');
            });

        } catch (\Throwable $e) {
            if(isset($this->playerToRemove))
                $this->playerToRemove->audit('team_players.remove', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al eliminar jugador');
        }

        $this->confirmingRemove = false;
        $this->playerToRemove = null;
    }

    public function getPlayerSearchResults()
    {
        if (empty($this->searchPlayer) || strlen($this->searchPlayer) < 2) {
            return collect([]);
        }

        if ($this->playerType === 'kids') {
            return Kid::where('full_name', 'like', "%{$this->searchPlayer}%")
                ->where('business_unit_id', $this->team->business_unit_id)
                ->where('type', 'JUGADOR')
                ->whereNotIn('id', function($query) {
                    $query->select('player_cix_id')
                        ->from('team_players')
                        ->where('team_id', $this->team->id)
                        ->whereNotNull('player_cix_id');
                })
                ->orderBy('full_name')
                ->limit(10)
                ->get();
        } else {
            return Customer::where(function($q) {
                $q->where('full_name', 'like', "%{$this->searchPlayer}%")
                    ->orWhere('email', 'like', "%{$this->searchPlayer}%")
                    ->orWhere('phone', 'like', "%{$this->searchPlayer}%");
            })
                ->whereNotIn('id', function($query) {
                    $query->select('player_fut_id')
                        ->from('team_players')
                        ->where('team_id', $this->team->id)
                        ->whereNotNull('player_fut_id');
                })
                ->orderBy('full_name')
                ->limit(10)
                ->get();
        }
    }

    public function render()
    {
        $teamPlayers = TeamPlayer::with(['playerCix', 'playerFut'])
            ->where('team_id', $this->team->id)
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $playerSearchResults = $this->getPlayerSearchResults();
        $stats = [
            'total' => $this->team->total_players,
        ];

        return view('livewire.teams.manage-players', [
            'teamPlayers' => $teamPlayers,
            'playerSearchResults' => $playerSearchResults,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}


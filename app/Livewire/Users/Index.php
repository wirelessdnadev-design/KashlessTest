<?php

namespace App\Livewire\Users;

use App\Models\UserProfile;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Role;
use App\Models\Complex;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * Componente Livewire para listar, buscar, filtrar y desactivar usuarios.
 * Permite paginación, filtros por rol, complejo y estado, además de confirmación de desactivación.
 * @package App\Livewire\Users
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/28/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego la aplicacion del scope en la consulta de usuarios para respetar los permisos de visualizacion segun el rol del usuario autenticado
 */

/**
 *  10/29/2025
 * author Ian Labrada
 * version 1.0.2
 * se agrego desactivacion de usuario y al desactivar cambia la contraseña a una compuesta por un string random y la fecha actual
 * se agrego auditoria en la desactivacion del usuario tanto en exito como en error
 */

/**
 * 10/30/2025
 * Author Ian Labrada
 * version 1.0.3
 * se quito el filter por phone ya que no es necesario en este componente
 */

/**
 * @date 2026/01/28
 * @author Ian Labrada
 * @version 1.0.4
 * se agregaron relaciones del user profile  business unit,concession,role,complex en la consulta
 * de usuarios para evitar consultas N+1 en la vista
 */

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_role = '';
    public $filter_complex = '';
    public $filter_status = '';

    protected $queryString = ['search', 'filter_role', 'filter_complex', 'filter_status'];

    public $confirmingDeactivate = false;
    public $userToDeactivate;

    public function mount()
    {
        $this->authorize('view', UserProfile::class);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function updatingFilterComplex()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        $scopeLevel = $user->getScopeLevel();
        $roles = $this->getAvailableRoles();
        $complexes = $scopeLevel === 'none'
            ? Complex::all()
            : Complex::where('id', auth()->user()->userProfile->complex_id)->get();
        $search = $this->search;
        $filter_role = $this->filter_role;
        $filter_complex = $this->filter_complex;
        $filter_status = $this->filter_status;

        $users = User::with('userProfile', 'userProfile.role', 'userProfile.complex', 'userProfile.businessUnit','userProfile.concession')
            ->applyScope()
            ->whereHas('userProfile', function ($q) use ($roles,$search, $filter_role, $filter_complex, $filter_status) {
                $q->whereIn('role_id', $roles->pluck('id'));
                if ($filter_role) {
                    $q->where('role_id', $filter_role);
                }
                if ($filter_complex) {
                    $q->where('complex_id', $filter_complex);
                }
                if ($filter_status !== '') {
                    $q->where('is_active', $filter_status);
                }
            })
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('livewire.users.index', [
            'users'     => $users,
            'roles'     => $roles,
            'complexes' => $complexes,
        ])->layout('layouts.app');
    }

    private function getAvailableRoles()
    {
        $userRole = auth()->user()->userProfile?->role;

        if (!$userRole)
            return collect();

        return $userRole
            ->childRoles()
            ->select('id', 'name')
            ->get();
    }

    public function confirmDeactivate($userId)
    {
        $this->userToDeactivate = User::with('userProfile')->find($userId);
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->userToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $user = $this->userToDeactivate;
                $userProfile = $user->userProfile;

                if (!$userProfile) {
                    session()->flash('error', 'El usuario no tiene perfil asociado.');
                    return;
                }

                $before = $userProfile->toArray();

                $random      = Str::random(5);
                $currentDate = Carbon::now();
                $newPassword = $random . $currentDate;

                $user->update([
                    'password' => Hash::make($newPassword),
                ]);

                $userProfile->update([
                    'is_active'  => false,
                    'updated_by' => auth()->id(),
                ]);

                $after = $userProfile->fresh()->toArray();

                $userProfile->audit('users.deactivate', $before, $after, true);

                session()->flash('success', 'Usuario desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if ($this->userToDeactivate && $this->userToDeactivate->userProfile)
                $this->userToDeactivate->userProfile->audit('users.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar el usuario.');
        }

        $this->confirmingDeactivate = false;
        $this->userToDeactivate = null;
    }

}

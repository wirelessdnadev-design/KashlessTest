<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Role;
use App\Models\Complex;
use App\Models\BusinessUnit;
use App\Models\Concession;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdateUserProfileRequest;
use Livewire\Component;
use App\Traits\FiltersByComplex;

/**
 * Componente Livewire para editar un usuario existente.
 * Permite actualizar datos básicos, rol, complejo, unidad de negocio y concesión.
 * Utiliza UpdateUserRequest y UpdateUserProfileRequest para la validación.
 * Guarda los cambios en una transacción. Muestra mensaje de éxito y redirige al listado.
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 12/11/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el originalmente activo para saber si bloquear el input estado para que no pueda desactivar desde la vista edit
 */

class Edit extends Component
{
    use FiltersByComplex;
    public User $user;

    public string $name = '';
    public string $email = '';
    public ?string $password = null;
    public ?string $password_confirmation = null;

    public bool $is_active = true;
    public string $role_id = '';
    public string $complex_id = '';
    public ?string $business_unit_id = null;
    public ?string $concession_id = null;
    public ?string $phone = '';

    public ?string $scopeLevel = null;
    public ?string $userScopeLevel = null;
    public $originallyActive;

    public function mount(User $user)
    {
        $this->authorize('update', UserProfile::class);
        $this->user  = $user;
        $this->name  = $user->name;
        $this->email = $user->email;

        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
            $this->complex_id = self::getUserComplexId();

        if ($user->userProfile) {
            $this->is_active        = $user->userProfile->is_active;
            $this->role_id          = $user->userProfile->role_id;
            $this->complex_id       = $user->userProfile->complex_id;
            $this->business_unit_id = $user->userProfile->business_unit_id;
            $this->concession_id    = $user->userProfile->concession_id;
            $this->phone            = $user->userProfile->phone;
            $this->originallyActive = $this->is_active;

            $role = Role::find($this->role_id);
            $this->scopeLevel       = $role?->scope_level;
        }
    }
    public function toggleActive()
    {
        if (! $this->originallyActive)
            $this->is_active = ! $this->is_active;
    }
    public function updatedRoleId($value)
    {
        $role = Role::find($value);
        $this->scopeLevel = $role?->scope_level;
    }

    public function updatedComplexId($value)
    {
        $this->business_unit_id = null;
        $this->concession_id = null;
    }

    public function rules()
    {
        $userRequest = (new UpdateUserRequest())->setUserId($this->user->id);

        $rules = array_merge(
            $userRequest->rules(),
            (new UpdateUserProfileRequest())->rules()
        );

        if ($this->scopeLevel === 'business_unit') {
            $rules['business_unit_id'] = 'required';
        }
        if ($this->scopeLevel === 'concession') {
            $rules['concession_id'] = 'required';
        }

        return $rules;
    }

    public function messages()
    {
        $messages = array_merge(
            (new UpdateUserRequest())->messages(),
            (new UpdateUserProfileRequest())->messages()
        );
        $messages['business_unit_id.required'] = 'Debes seleccionar una unidad de negocio.';
        $messages['concession_id.required']    = 'Debes seleccionar una concesión.';

        return $messages;
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $user = $this->user;
                $user->load('userProfile');
                $before = $user->toArray();
                $userData = [
                    ...$this->only(['name', 'email']),
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $this->user->update($userData);

                if ($this->user->userProfile) {
                    $this->user->userProfile->update([
                        ...$this->only([
                            'role_id',
                            'complex_id',
                            'business_unit_id',
                            'concession_id',
                            'phone',
                            'is_active',
                        ]),
                        'updated_by' => auth()->id(),
                    ]);
                }

                $this->user->audit('users.update', $before, $this->user->load('userProfile')->toArray(), true);
                session()->flash('success', 'Usuario actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->user))
                $this->user->audit('users.update', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al actualizar el usuario.');
        }

        return redirect()->route('users.index');
    }

    public function render()
    {
        $roles = $this->getAvailableRoles();
        $complexes = Complex::applyScope()
            ->where('is_active', true)
            ->get();
        $businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();
        $concessions = Concession::forUserComplex()
            ->where('is_active', true)
            ->get();

        return view('livewire.users.edit', [
            'roles'          => $roles,
            'complexes'      => $complexes,
            'businessUnits'  => $businessUnits,
            'concessions'    => $concessions,
            'scopeLevel'     => $this->scopeLevel,
            'userScopeLevel' => $this->userScopeLevel,
        ])->layout('layouts.app');
    }

    private function getAvailableRoles()
    {
        $userRole = auth()->user()->userProfile?->role;
        if (!$userRole) {
            return collect();
        }
        return $userRole
            ->childRoles()
            ->where('is_active', true)
            ->get();
    }
}

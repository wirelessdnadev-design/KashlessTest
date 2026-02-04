<?php

namespace App\Livewire\Users;

use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Models\Concession;
use App\Models\Role;
use App\Traits\FiltersByComplex;
use Livewire\Component;
use App\Models\User;
use App\Models\UserProfile;
use App\Http\Requests\StoreUserProfileRequest;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para crear un nuevo usuario.
 * Permite ingresar datos básicos y asignación de rol, complejo, unidad de negocio y concesión.
 * Utiliza StoreUserRequest y StoreUserProfileRequest para la validación.
 * Guarda usuario y usuario Xolos en una transacción. Muestra mensaje de éxito y redirige al listado.
 * @package App\Livewire\Users
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 *  * 10/21/2025
  * author Ian Labrada
  * version 1.0.1
  * se agrego la funcion mount para asignar el complex_id si no es IT o Director
  * se actualizo el rules para validar los campos de unidad de negocio y concesion dependiendo del rol seleccionado
  * y se actualizo el messages para los mensajes de validacion personalizados por rol seleccionado
  */

/**
 *  10/30/2025
 * @Author Ian Labrada
 * version 1.0.2
 * se agrego el filtro por complejo en el trait FiltersByComplex para que al crear un usuario
 * si el usuario autenticado tiene un complejo asignado y su scope_level no es none
 * el select de complejo se filtre automaticamente por el complejo del usuario autenticado asi como en las unidades de negocio y concesiones
 */

class Create extends Component
{
    use FiltersByComplex;
    public string  $name = '';
    public string  $email = '';
    public string  $password = '';
    public string  $password_confirmation = '';
    public bool    $is_active = true;
    public ?string $role_id = null;
    public ?string $complex_id = null;
    public ?string $business_unit_id = null;
    public ?string $concession_id = null;
    public ?string $phone = null;
    public ?string $scopeLevel = null;
    public ?string $userScopeLevel = null;

    public function mount()
    {
        $this->authorize('create', UserProfile::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
            $this->complex_id = self::getUserComplexId();
    }

    public function rules()
    {
        $rules = array_merge(
            (new StoreUserRequest())->rules(),
            (new StoreUserProfileRequest())->rules()
        );
        $selectedRole = Role::find($this->role_id);
        $scopeLevel = $selectedRole?->scope_level;
        if ($scopeLevel === 'business_unit') {
            $rules['business_unit_id'] = 'required';
        }
        if ($scopeLevel === 'concession') {
            $rules['concession_id'] = 'required';
        }
        return $rules;
    }

    public function messages()
    {
        $messages = array_merge(
            (new StoreUserRequest())->messages(),
            (new StoreUserProfileRequest())->messages()
        );
        $messages['business_unit_id.required'] = 'Debes seleccionar una unidad de negocio.';
        $messages['concession_id.required'] = 'Debes seleccionar una concesión.';

        return $messages;
    }

    public function updatedRoleId($value)
    {
        $role = Role::find($value);
        $this->scopeLevel = $role?->scope_level;
    }
    public function save()
    {
        $this->validate();
        try {
            DB::transaction(function () {
                $user = User::create([
                    ...$this->only(['name', 'email']),
                    'password' => Hash::make($this->password),
                ]);

                $user->userProfile()->create([
                    ...$this->only([
                        'role_id',
                        'complex_id',
                        'business_unit_id',
                        'concession_id',
                        'phone',
                        'is_active',
                    ]),
                    'code'       => strtoupper(Str::random(32)),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $user->audit('users.create', null, $user->load('userProfile')->toArray(), true);
                session()->flash('success', 'Usuario creado correctamente!');
                return redirect()->route('users.index');
            });
        } catch (\Throwable $e) {
            if (isset($user))
                $user->audit('users.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear el usuario.');
        }
    }

    public function render()
    {
        $isItOrDirector = self::isItOrDirector();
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
        $selectedRole = Role::find($this->role_id);
        $scopeLevel = $selectedRole?->scope_level;

        return view('livewire.users.create', [
            'roles' => $roles,
            'complexes' => $complexes,
            'businessUnits' => $businessUnits,
            'concessions' => $concessions,
            'isItOrDirector' => $isItOrDirector,
            'scopeLevel' => $scopeLevel,
        ])->layout('layouts.app');
    }

    private function getAvailableRoles()
    {
        $userRole = auth()->user()->userProfile?->role;

        if (!$userRole)
            return collect();

        return $userRole
            ->childRoles()
            ->where('is_active', true)
            ->get();
    }
}


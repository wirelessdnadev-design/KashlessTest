<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\HasAudit;
use App\Traits\HasScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

/**
 * Modelo Eloquent para los usuarios del sistema.
 * Extiende Authenticatable y usa traits para autenticación, perfil, notificaciones y API tokens.
 * Define relaciones y utilidades como iniciales y usuario Xolos.
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.1
 */

/**
 *  @version 1.0.2
 * @author Ian Labrada
 * se agrega el método canAccessComplex para verificar acceso a un complejo específico.
 * y se cambio de user xolos a user profile
 * 23/10/2025
 */

/**
 * 10/28/2025
 * author Ian Labrada
 * version 1.0.3
 * se agrego la funcion hasPermissionForModule para que verifique si el rol tiene permisos para un modulo especifico
 * y la funcion getScopeLevel para obtener el nivel de scope del rol del usuario
 * y la funcion hasScope para verificar si el usuario tiene un scope especifico
 * asi como la funcion hasLimitedScope para verificar si el usuario tiene un scope limitado
 */

/**
 * 15/01/2026
 * author Ian Labrada
 * version 1.0.4
 * se agrego loadMissing a la funcion hasPermission para no cargar innecesariamente las relaciones y
 * evitar consultas adicionales si ya estan cargadas
 */

class User extends Authenticatable
{
    use HasApiTokens;
    use HasScope;
    use HasAudit;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials(): string
    {
        $names = explode(' ', trim($this->name ?? ''));
        $initials = collect($names)
            ->filter(fn ($n) => strlen($n) > 0)
            ->map(fn ($n) => strtoupper($n[0]))
            ->take(2)
            ->implode('');

        return $initials ?: 'U';
    }

    public function userProfile(){
        return $this->hasOne(UserProfile::class);
    }

    public function role()
    {
        return $this->hasOneThrough(Role::class, UserProfile::class, 'user_id', 'id', 'id', 'role_id');
    }

    public function hasPermissionForModule(string $module): bool
    {
        $this->loadMissing('userProfile.role.permissions');

        $role = $this->userProfile?->role;
        if (!$role) return false;

        return $role->permissions->contains('module', $module);
    }

    public function hasPermission(string $permissionName): bool
    {
        $this->loadMissing('userProfile.role.permissions');

        $role = $this->userProfile?->role;
        if (!$role) return false;

        return $role->permissions->contains('name', $permissionName)
            || $role->permissions->contains('key', $permissionName);
    }

    public function getScopeLevel(): string
    {
        $this->loadMissing('userProfile.role');

        return $this->userProfile?->role?->scope_level ?? 'none';
    }

    public function hasScope(string $scope): bool
    {
        return $this->getScopeLevel() === $scope;
    }

    public function hasLimitedScope(): bool
    {
        return $this->getScopeLevel() !== 'none';
    }


}

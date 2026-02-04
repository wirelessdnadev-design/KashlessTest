<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent para los roles del sistema.
 * Define relaciones con usuarios, permisos y usuario creador/modificador.
 * Usa ULID como clave primaria y soporta factoría.
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.1
 */

/**
 * 10/24/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el scope_limited al fillable y cast de scope_limited a boolean asi como las funciones de childRoles y parentRoles
 */

/**
 * @version 1.0.2
 * @author Ian Labrada
 * se agrego la const scopes y la funcion getScopeLabelAttribute para obtener la etiqueta del scope level
 * 28/10/2025
 */

class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory;
    use HasUlids;
    use HasAudit;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'code',
        'name',
        'slug',
        'is_active',
        'created_by',
        'updated_by',
        'scope_level',
    ];
    protected $casts = [
        'scope_level' => 'string',
    ];

    public const scopes = [
        'none' => 'Sin restricción',
        'complex' => 'Complejo',
        'business_unit' => 'Unidad de negocio',
        'concession' => 'Concesión',
    ];

    public function getScopeLabelAttribute(): string
    {
        return self::scopes[$this->scope_level] ?? 'Desconocido';
    }

    public function users(){
        return $this->hasMany(User::class);
    }
    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    public function hasPermission(string $permissionName): bool
    {
        return $this->permissions->contains('name', $permissionName);
    }

    public function childRoles()
    {
        return $this->belongsToMany(Role::class, 'role_roles', 'role_id', 'child_role_id');
    }

    public function parentRoles()
    {
        return $this->belongsToMany(Role::class, 'role_roles', 'child_role_id', 'role_id');
    }

}

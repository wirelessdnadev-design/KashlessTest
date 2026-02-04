<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent para los permisos del sistema.
 * Define la relación muchos a muchos con roles.
 * Usa ULID como clave primaria y soporta factoría.
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 */
class Permission extends Model
{
    /** @use HasFactory<\Database\Factories\PermissionFactory> */
    use HasFactory;
    use HasUlids;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['name','description'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}

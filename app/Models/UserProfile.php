<?php
namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

/**
 * Modelo Eloquent para usuario perfil.
 * Define relaciones con usuario, rol, complejo, unidad de negocio, concesión y usuarios creador/modificador.
 * Usa ULID como clave primaria y soporta factoría.
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * @version 1.0.1
 * @author Ian Labrada
 * Se cambio el $table de xolos a profiles.
 * 15/10/2024
 */

class UserProfile extends Model
{
    use HasFactory;
    use HasUlids;
    use HasAudit;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'user_profiles';

    protected $fillable = [
        'code',
        'role_id',
        'complex_id',
        'business_unit_id',
        'concession_id',
        'phone',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function concession()
    {
        return $this->belongsTo(Concession::class);
    }

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function complex()
    {
        return $this->belongsTo(Complex::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

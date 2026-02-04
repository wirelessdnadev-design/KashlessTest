<?php

namespace App\Models;

use App\Traits\FiltersByComplex;
use App\Traits\HasAudit;
use App\Traits\HasTicket;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    /** @use HasFactory<\Database\Factories\TicketMessageFactory> */
    use HasFactory;
    use HasUlids;
    use HasAudit;
    use HasTicket;
    use FiltersByComplex;

    protected $fillable = ['code','content', 'business_unit_id','concession_id','created_by','updated_by', 'is_active' ];

    public function businessUnit(){
        return $this->belongsTo(BusinessUnit::class);
    }

    public function concession(){
        return $this->belongsTo(Concession::class);
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function userProfile(){
        return $this->hasMany(UserProfile::class);
    }
}

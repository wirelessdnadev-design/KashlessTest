<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketPolicy extends Model
{
    /** @use HasFactory<\Database\Factories\TicketPolicyFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = ['code','content', 'business_unit_id','concession_id','created_by','updated_by', 'is_active' ];

    public function businessUnit(){
        return $this->belongsTo(BusinessUnit::class);
    }

    public function concession(){
        return $this->belongsTo(Concession::class);
    }

    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }


}

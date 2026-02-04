<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasMatchRefereeFeeScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMatchRefereeFee extends Model
{
    use HasFactory, HasUlids, HasAudit, HasMatchRefereeFeeScope;
    protected $fillable = [
        'tournament_match_id',
        'team_id',
        'amount',
        'status',
        'service_sale_id',
        'service_id',
        'paid_at',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'paid_at' => 'date',
    ];

    public function tournamentMatch()
    {
        return $this->belongsTo(TournamentMatch::class, 'tournament_match_id');
    }
    public function team()
    {
        return $this->belongsTo(Teams::class, 'team_id');
    }
    public function serviceSale()
    {
        return $this->belongsTo(ServiceSale::class, 'service_sale_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}

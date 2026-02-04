<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasServiceScope;

class Service extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceFactory> */
    use HasFactory;
    use HasUlids;
    use HasAudit;
    use HasServiceScope;

    protected $fillable = ['code','slug', 'name', 'description', 'price', 'category_id','image_url', 'is_active', 'created_by', 'updated_by' ];

    public function category(){
        return $this->belongsTo(ServiceCategory::class);
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}

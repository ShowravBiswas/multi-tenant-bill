<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = ['flat_id', 'category_id', 'owner_id', 'month', 'amount', 'status', 'notes', 'due_carried'];

    protected static function booted()
    {
        static::addGlobalScope('owner', function (Builder $builder) {
            if ($tenantOwner = app('tenant.owner_id') ?? null) {
                $builder->where('owner_id', $tenantOwner);
            }
        });
    }

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
    public function category()
    {
        return $this->belongsTo(BillCategory::class, 'category_id');
    }
}

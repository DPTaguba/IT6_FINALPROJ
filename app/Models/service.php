<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_minutes',
        'category',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_minutes' => 'integer',
    ];

    public function jobOrders(): BelongsToMany
    {
        $jobOrderKey = Schema::hasColumn('job_order_service', 'job_order_id')
            ? 'job_order_id'
            : 'appointment_id';

        return $this->belongsToMany(JobOrder::class, 'job_order_service', 'service_id', $jobOrderKey)
                    ->withPivot('price')
                    ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference_number',
        'customer_id',
        'vehicle_id',
        'employee_id',
        'job_order_date',
        'status',
        'problem_description',
        'notes',
        'labor_total',
        'parts_total',
        'total_cost',
    ];

    protected $casts = [
        'job_order_date' => 'datetime',
        'labor_total' => 'decimal:2',
        'parts_total' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public static function dateColumn(): string
    {
        return Schema::hasColumn('job_orders', 'job_order_date') ? 'job_order_date' : 'appointment_date';
    }

    public function getJobOrderDateAttribute($value)
    {
        $rawValue = $value ?? $this->attributes['appointment_date'] ?? null;

        return $rawValue ? $this->asDateTime($rawValue) : null;
    }

    public function setJobOrderDateAttribute($value): void
    {
        $this->attributes[static::dateColumn()] = $value;
    }

    public function getAppointmentDateAttribute($value)
    {
        $rawValue = $value ?? $this->attributes['job_order_date'] ?? null;

        return $rawValue ? $this->asDateTime($rawValue) : null;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function services(): BelongsToMany
    {
        $jobOrderKey = Schema::hasColumn('job_order_service', 'job_order_id')
            ? 'job_order_id'
            : 'appointment_id';

        return $this->belongsToMany(Service::class, 'job_order_service', $jobOrderKey, 'service_id')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'customer_group_id',
        'name',
        'email',
        'phone',
        'password',
        'address',
        'date_of_birth',
        'gender',
        'nic',
        'id_number',
        'status',
        'customer_type',
        'registration_date',
        'emergency_contact',
        'preferred_contact_method',
        'notification_preferences',
        'password_reset_at',
        'password_changed_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'registration_date' => 'date',
        'notification_preferences' => 'array',
        'password_reset_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    /**
     * Get the vehicles owned by this customer.
     */
    public function vehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class, 'customer_vehicles')
                    ->withPivot(['purchase_date', 'mileage', 'last_service_date', 'next_service_date', 'notes'])
                    ->withTimestamps();
    }

    /**     * Get the group for this customer.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class, 'customer_group_id');
    }

    /**     * Get the job cards for this customer.
     */
    public function jobCards(): HasMany
    {
        return $this->hasMany(JobCard::class);
    }

    /**
     * Get the invoices for this customer.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get SMS logs for this customer.
     */
    public function smsLogs(): HasMany
    {
        return $this->hasMany(SmsLog::class, 'reference_id')->where('reference_type', 'customer');
    }

    /**
     * Check if customer has birthday today.
     */
    public function hasBirthdayToday(): bool
    {
        return $this->date_of_birth && 
               $this->date_of_birth->format('m-d') === now()->format('m-d');
    }

    /**
     * Get full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        return $this->name;
    }
}

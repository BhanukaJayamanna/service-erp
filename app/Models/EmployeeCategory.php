<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    /**
     * Get the employees for this category.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'category_id');
    }

    /**
     * Get active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get employees count for this category.
     */
    public function getEmployeesCountAttribute(): int
    {
        return $this->employees()->count();
    }
}
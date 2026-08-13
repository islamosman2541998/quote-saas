<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'slug', 'email', 'phone', 'status'])]
class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory, SoftDeletes;

    public function settings(): HasOne
    {
        return $this->hasOne(CompanySetting::class);
    }

    public function sequence(): HasOne
    {
        return $this->hasOne(CompanySequence::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class)->withoutGlobalScopes();
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->withoutGlobalScopes();
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class)->withoutGlobalScopes();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}

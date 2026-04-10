<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'contact_email',
        'location',
        'material_certifications',
        'last_audit_date',
        'status',
    ];

    protected $casts = [
        'last_audit_date' => 'date',
    ];

    public function layups(): HasMany
    {
        return $this->hasMany(CltLayup::class);
    }

    public function getTotalLayupsAttribute(): int
    {
        return $this->layups()->count();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('location', 'like', "%{$search}%");
    }
}

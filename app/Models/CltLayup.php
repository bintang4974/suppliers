<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CltLayup extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clt_layups';

    protected $fillable = [
        'supplier_id',
        'name',
        'thickness',
        'ply_count',
        'species_grade',
        'revision',
        'status',
        'description',
    ];

    protected $casts = [
        'thickness' => 'decimal:2',
        'ply_count' => 'integer',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function layers(): HasMany
    {
        return $this->hasMany(CltLayer::class, 'layup_id')->orderBy('layer_order');
    }

    public function recalculateStats(): void
    {
        $layers = $this->layers()->get();
        $this->update([
            'ply_count' => $layers->count(),
            'thickness' => $layers->sum('thickness'),
        ]);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CltLayer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clt_layers';

    protected $fillable = [
        'layup_id',
        'layer_order',
        'thickness',
        'width',
        'angle',
        'grade',
    ];

    protected $casts = [
        'layer_order' => 'integer',
        'thickness' => 'decimal:2',
        'width' => 'decimal:2',
        'angle' => 'decimal:2',
    ];

    public function layup(): BelongsTo
    {
        return $this->belongsTo(CltLayup::class, 'layup_id');
    }

    public function isLongitudinal(): bool
    {
        return (float) $this->angle === 0.0;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerRfmScore extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        'user_id',
        'recency',
        'frequency',
        'monetary',
        'r_score',
        'f_score',
        'm_score',
        'rfm_score',
        'segment',
        'analyzed_at',
    ];

    protected $casts = [
        'analyzed_at' => 'datetime',
        'monetary' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historique extends Model
{
    protected $table = 'historique';

    public $timestamps = false; // pas de updated_at dans cette table

    protected $fillable = [
        'user_id',
        'action',
        'entite_type',
        'entite_id',
        'details',
    ];

    protected $casts = [
        'details' => 'array', // JSONB <-> tableau PHP automatique
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
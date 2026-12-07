<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationReview extends Model
{
    protected $table = 'reviews';

    protected $primaryKey = 'id_review';

    protected $fillable = [
        'id_user',
        'id_location',
        'id_session',
        'rating',
        'komentar',
        'balasan_admin',
        'dibalas_pada',
    ];

    protected $casts = [
        'rating' => 'integer',
        'dibalas_pada' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(
            Location::class,
            'id_location',
            'id_location'
        );
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(
            ChargingSession::class,
            'id_session',
            'id_session'
        );
    }
}

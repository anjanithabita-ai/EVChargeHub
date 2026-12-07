<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Operator extends Model
{
    protected $table = 'operators';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_operator',
        'id_location',
        'status',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(
            Location::class,
            'id_location',
            'id_location'
        );
    }
}

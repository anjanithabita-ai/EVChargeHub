<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChargingSession extends Model
{
    protected $table = 'charging_sessions';

    protected $primaryKey = 'id_session';

    protected $fillable = [
        'id_user',
        'id_vehicle',
        'id_charger',
        'id_tariff',
        'waktu_mulai',
        'waktu_selesai',
        'energi_kwh',
        'durasi_menit',
        'total_biaya',
        'status',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];
}

<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Vehicle;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'nomor_telepon',
        'foto',
        'role',
        'status_akun',
        'saldo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'id_user', 'id_user');
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class, 'id_user', 'id_user')->latest();
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'saldo' => 'decimal:2',
        ];
    }
}
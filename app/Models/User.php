<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'alamat',
        'email',
        'image',
        'password',
        'role_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return (int) $this->role_id === 1;
    }

    public function isMember(): bool
    {
        return (int) $this->role_id === 2;
    }

    public function totalKeranjang(): int
    {
        return Temp::where('id_user', $this->id)->count();
    }

    public function totalBooking(): int
    {
        return BookingDetail::whereIn('id_booking', function ($query) {
            $query->select('id_booking')
                ->from((new Booking)->getTable())
                ->where('id_user', $this->id);
        })->count();
    }

    public function totalSedangPinjam(): int
    {
        return PinjamDetail::whereIn('no_pinjam', function ($query) {
            $query->select('no_pinjam')
                ->from((new Pinjam)->getTable())
                ->where('id_user', $this->id);
        })->where('status', 'Pinjam')->count();
    }

    public function totalRiwayatPinjam(): int
    {
        return PinjamDetail::whereIn('no_pinjam', function ($query) {
            $query->select('no_pinjam')
                ->from((new Pinjam)->getTable())
                ->where('id_user', $this->id);
        })->count();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    public const STATUS_DIKONFIRMASI = 'Dikonfirmasi';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    public const BAYAR_BELUM = 'Belum Bayar';
    public const BAYAR_LUNAS = 'Lunas';
    public const BAYAR_DIBATALKAN = 'Dibatalkan';

    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_lapangan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
        'status_bayar',
        'total_bayar',
    ];

    protected $casts = [
        'total_bayar' => 'integer',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_DIBATALKAN);
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id_lapangan');
    }
}
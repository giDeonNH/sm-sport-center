<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    use HasFactory;

    public const STATUS_TERSEDIA = 'Tersedia';
    public const STATUS_MAINTENANCE = 'Maintenance';

    protected $table = 'lapangan';
    protected $primaryKey = 'id_lapangan';
    public $timestamps = false;

    protected $fillable = [
        'nama_lapangan',
        'jenis_lapangan',
        'tarif_per_jam',
        'status',
    ];

    protected $casts = [
        'tarif_per_jam' => 'integer',
    ];

    public function isTersedia(): bool
    {
        return $this->status === self::STATUS_TERSEDIA;
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_lapangan', 'id_lapangan');
    }
}
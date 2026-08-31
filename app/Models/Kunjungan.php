<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungans';

    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'pengunjung_id',
        'tanggal_kunjungan',
        'keperluan',
    ];

    public function pengunjung()
    {
        return $this->belongsTo(
            Pengunjung::class,
            'pengunjung_id',
            'id_pengunjung'
        );
    }
}
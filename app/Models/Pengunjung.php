<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengunjung extends Model
{
    use HasFactory;

    protected $table = 'pengunjungs';

    protected $primaryKey = 'id_pengunjung';

    protected $fillable = [
        'nisn_nip',
        'nama',
        'kelas_jabatan',
    ];

    public function kunjungan()
    {
        return $this->hasMany(
            Kunjungan::class,
            'pengunjung_id',
            'id_pengunjung'
        );
    }
}
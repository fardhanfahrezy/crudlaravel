<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $primaryKey = 'nim_mahasiswa';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'nim_mahasiswa',
        'nama_mahasiswa',
        'angkatan_mahasiswa',
        'kd_prodi'
    ];

    public function prodi()
    {
        return $this->belongsTo(
            Prodi::class,
            'kd_prodi',
            'kd_prodi'
        );
    }
}

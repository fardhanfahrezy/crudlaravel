<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;

    protected $table = 'prodi';

    protected $primaryKey = 'kd_prodi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kd_prodi',
        'nama_prodi'
    ];

    public function mahasiswa()
    {
        return $this->hasMany(
            Mahasiswa::class,
            'kd_prodi',
            'kd_prodi'
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerangan extends Model
{
    protected $table = 'penerangan';

    protected $fillable = [
        'nama_jalan',
        'kelurahan_id',
        'kondisi',
        'keterangan'
    ];

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'kelurahan_id');
    }
}



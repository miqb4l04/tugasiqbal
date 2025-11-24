<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kerusakan extends Model
{
    protected $table = 'rusak';
    protected $primaryKey = 'id_rusak';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_rusak',
        'id_barang',
        'nip',
        'deskripsi_rusak',
        'penanganan',
        'tgl_lapor',
    ];
}

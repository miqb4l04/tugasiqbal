<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'pinjam_kembali';
    protected $primaryKey = 'id_pinjam';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_pinjam',
        'nama',
        'nip',
        'tgl_pinjam',
        'tgl_rencana_kembali',
        'keperluan',
    ];
}

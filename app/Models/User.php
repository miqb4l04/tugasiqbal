<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // ✅ pastikan sesuai nama tabel di database
    protected $table = 'm_pegawai';

    protected $primaryKey = 'id'; // kalau primary key pakai kolom id
    public $timestamps = false;   // karena tabel m_pegawai ga ada created_at/updated_at

    protected $fillable = [
        'username',
        'password',
        'nip',
        'nama_pegawai',
        'nipbaru',
        'id_golongan',
        'id_unitkerja',
        'id_eselon',
        'is_aktif',
        'is_admin'
    ];

    protected $hidden = [
        'password',
    ];

    // ✅ biar Laravel login pakai username, bukan email
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}

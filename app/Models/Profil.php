<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profil_komunitas';
    protected $primaryKey = 'profil_id';
    protected $fillable = ['nama_komunitas', 'tentang', 'visi', 'misi', 'alamat', 'email', 'no_hp', 'instagram'];
}
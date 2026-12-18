<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Struktur extends Model
{
    protected $table = 'struktur';
    protected $primaryKey = 'struktur_id';
    protected $fillable = ['nama', 'jabatan', 'foto', 'urutan'];

    public function getRouteKeyName()
    {
        return 'struktur_id';
    }
}
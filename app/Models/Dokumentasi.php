<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    protected $table = 'dokumentasi';
    protected $primaryKey = 'dokumentasi_id';
    protected $fillable = ['proker_id', 'judul', 'deskripsi', 'foto', 'tanggal'];
    protected $casts = ['tanggal' => 'date'];

    public function proker()
    {
        return $this->belongsTo(Proker::class, 'proker_id', 'proker_id');
    }

    public function getRouteKeyName()
    {
        return 'dokumentasi_id';
    }
}
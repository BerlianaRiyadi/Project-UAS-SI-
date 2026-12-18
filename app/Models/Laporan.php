<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'laporan_id';
    protected $fillable = ['user_id', 'jenis', 'judul', 'periode', 'isi', 'file', 'status'];

    public function getRouteKeyName()
    {
        return 'laporan_id';
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function scopeDipublikasikan($query)
    {
        return $query->where('status', 'dipublikasikan');
    }
}
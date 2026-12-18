<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';
    protected $primaryKey = 'pengeluaran_id';
    protected $fillable = ['kampanye_id', 'user_id', 'tanggal', 'keterangan', 'nominal', 'bukti'];
    protected $casts = ['tanggal' => 'date'];

    public function getRouteKeyName()
    {
        return 'pengeluaran_id';
    }

    public function kampanye()
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_id', 'kampanye_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
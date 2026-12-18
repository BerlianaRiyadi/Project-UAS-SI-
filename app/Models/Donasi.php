<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $table = 'donasi';
    protected $primaryKey = 'donasi_id';
    protected $fillable = ['user_id','kampanye_id','nama_donatur','email','no_hp','nominal','pesan','is_anonim'];

    public function kampanye()
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_id', 'kampanye_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'donasi_id', 'donasi_id');
    }

    public function getRouteKeyName()
    {
        return 'donasi_id';
    }
}

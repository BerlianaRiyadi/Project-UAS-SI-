<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'pembayaran_id';
    protected $fillable = ['donasi_id','order_id','metode','status','snap_token','waktu_bayar'];

    public function donasi()
    {
        return $this->belongsTo(Donasi::class, 'donasi_id', 'donasi_id');
    }
}
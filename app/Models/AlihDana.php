<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlihDana extends Model
{
    protected $table = 'alih_dana';
    protected $primaryKey = 'alih_dana_id';
    protected $fillable = ['kampanye_asal_id', 'kampanye_tujuan_id', 'user_id', 'nominal', 'tanggal', 'keterangan'];
    protected $casts = ['tanggal' => 'date'];

    public function kampanyeAsal()
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_asal_id', 'kampanye_id');
    }

    public function kampanyeTujuan()
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_tujuan_id', 'kampanye_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
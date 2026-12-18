<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kampanye extends Model
{
    protected $table = 'kampanye';
    protected $primaryKey = 'kampanye_id';
    protected $fillable = ['proker_id','judul','deskripsi','gambar','target_dana','tanggal_mulai','tanggal_selesai','status'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function proker()
    {
        return $this->belongsTo(Proker::class, 'proker_id', 'proker_id');
    }

    public function donasi()
    {
        return $this->hasMany(Donasi::class, 'kampanye_id', 'kampanye_id');
    }

    // Total donasi yang pembayarannya berhasil
    public function getTerkumpulAttribute()
    {
        return $this->donasi()
            ->whereHas('pembayaran', fn ($q) => $q->where('status', 'berhasil'))
            ->sum('nominal');
    }

    // draf | belum_dibuka | aktif | selesai | ditutup
    public function getStatusKampanyeAttribute()
    {
        if ($this->status === 'draf')    return 'draf';
        if ($this->status === 'ditutup') return 'ditutup';

        $hari = now()->startOfDay();
        if ($hari->lt($this->tanggal_mulai))  return 'belum_dibuka';
        if ($hari->gt($this->tanggal_selesai)) return 'selesai';
        return 'aktif';
    }

    public function getRouteKeyName()
    {
        return 'kampanye_id';
    }

    public function getAlihMasukAttribute(): int
    {
        return (int) \App\Models\AlihDana::where('kampanye_tujuan_id', $this->kampanye_id)->sum('nominal');
    }

    public function getAlihKeluarAttribute(): int
    {
        return (int) \App\Models\AlihDana::where('kampanye_asal_id', $this->kampanye_id)->sum('nominal');
    }

    public function getTotalPengeluaranAttribute(): int
    {
        return (int) \App\Models\Pengeluaran::where('kampanye_id', $this->kampanye_id)->sum('nominal');
    }

    public function getDanaTersediaAttribute(): int
    {
        return (int) $this->terkumpul + $this->alih_masuk - $this->alih_keluar - $this->total_pengeluaran;
    }

}

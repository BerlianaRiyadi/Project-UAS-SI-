<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proker extends Model
{
    protected $table = 'proker';
    protected $primaryKey = 'proker_id';
    protected $fillable = ['nama_proker','deskripsi','lokasi','tanggal_mulai','tanggal_selesai','status'];

    public function kampanye()
    {
        return $this->hasMany(Kampanye::class, 'proker_id', 'proker_id');
    }

    public function getRouteKeyName()
    {
        return 'proker_id';
    }

    public function getTotalDonasiAttribute(): int
    {
        return (int) $this->kampanye->sum(fn ($k) => $k->terkumpul);
    }

    public function getAlihMasukAttribute(): int
    {
        return (int) $this->kampanye->sum(fn ($k) => $k->alih_masuk);
    }

    public function getAlihKeluarAttribute(): int
    {
        return (int) $this->kampanye->sum(fn ($k) => $k->alih_keluar);
    }

    public function getTotalPengeluaranAttribute(): int
    {
        return (int) $this->kampanye->sum(fn ($k) => $k->total_pengeluaran);
    }

    public function getDanaTersediaAttribute(): int
    {
        return (int) $this->kampanye->sum(fn ($k) => $k->dana_tersedia);
    }
}

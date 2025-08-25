<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'harga_beli',
        'harga_jual',
        'satuan',
        'deskripsi'
    ];

    protected $casts = [
        'harga_beli' => 'integer',
        'harga_jual' => 'integer'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function stokMasuk()
    {
        return $this->hasMany(Stok::class, 'barang_id')->where('tipe', 'masuk');
    }

    public function stokKeluar()
    {
        return $this->hasMany(Stok::class, 'barang_id')->where('tipe', 'keluar');
    }

    public function getTotalStokAttribute()
    {
        $masuk = $this->stokMasuk()->sum('jumlah');
        $keluar = $this->stokKeluar()->sum('jumlah');
        return $masuk - $keluar;
    }
}

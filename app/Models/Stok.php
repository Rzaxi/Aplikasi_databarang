<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $table = 'stoks';
    
    protected $fillable = [
        'barang_id',
        'tipe',
        'jumlah',
        'tanggal',
        'keterangan'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}

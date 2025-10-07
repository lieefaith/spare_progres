<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeBarang extends Model
{
    protected $table = 'tipe_barang';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'kategori',
        'jenis_id'
    ];

    public function listBarangs()
    {
        return $this->hasMany(ListBarang::class, 'tipe_id');
    }

    public function detailBarangs()
    {
        return $this->hasMany(DetailBarang::class, 'tipe_id');
    }

    public function jenis()
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'kode_barang';
    protected $guarded = [];
    public function penjualans(){
        return $this->hasMany(Penjualan::class, 'kode_barang');
    }
}

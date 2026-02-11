<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $primaryKey = 'no_pelanggan';
    protected $guarded = [];
    public function barangs(){
        return $this->hasMany(Barang::class, 'no_pelanggan');
    }
}

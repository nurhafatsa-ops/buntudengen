<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destinasi extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'alamat', 'jam_operasional'];

public function fasilitas() { return $this->hasMany(Fasilitas::class); }
public function jenisTikets() { return $this->hasMany(JenisTiket::class); }
public function ulasans() { return $this->hasMany(Ulasan::class); }
}

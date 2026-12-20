<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTiket extends Model
{
    protected $fillable = ['destinasi_id', 'nama', 'harga'];

public function destinasi() { return $this->belongsTo(Destinasi::class); }
public function kunjungans() { return $this->hasMany(Kunjungan::class); }
}

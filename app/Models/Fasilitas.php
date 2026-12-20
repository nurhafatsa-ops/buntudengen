<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
protected $fillable = ['destinasi_id', 'nama'];

public function destinasi() { return $this->belongsTo(Destinasi::class); }
}

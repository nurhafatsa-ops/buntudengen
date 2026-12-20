<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $fillable = ['destinasi_id', 'nama', 'rating', 'komentar', 'status'];

public function destinasi() { return $this->belongsTo(Destinasi::class); }
}

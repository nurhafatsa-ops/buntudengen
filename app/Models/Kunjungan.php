<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $fillable = ['jenis_tiket_id', 'user_id', 'tanggal', 'jumlah_pengunjung', 'asal_daerah'];

public function jenisTiket() { return $this->belongsTo(JenisTiket::class); }
public function user() { return $this->belongsTo(User::class); }
}

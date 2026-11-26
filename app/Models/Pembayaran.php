<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = ['id_reservasi', 'total_bayar', 'bukti_pembayaran', 'status_pembayaran', 'alasan_penolakan'];
}

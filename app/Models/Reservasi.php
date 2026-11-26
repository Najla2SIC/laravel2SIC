<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    protected $fillable = [
        'kode_reservasi', 'id_user', 'id_layanan', 'id_stylist',
        'tanggal_reservasi', 'jam_reservasi', 'total_harga', 'status_reservasi', 'catatan'
    ];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id'); }
    public function layanan() { return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan'); }
    public function stylist() { return $this->belongsTo(Stylist::class, 'id_stylist', 'id_stylist'); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'id_reservasi', 'id_reservasi'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stylist extends Model
{
    protected $table = 'stylist';
    protected $primaryKey = 'id_stylist';
    protected $fillable = ['nama_stylist', 'spesialisasi', 'no_hp', 'status_kerja'];
}

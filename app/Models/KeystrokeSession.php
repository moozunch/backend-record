<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeystrokeSession extends Model
{
    use HasFactory;

    // Beritahu Laravel Primary Key kita adalah session_id (String/UUID)
    protected $primaryKey = 'session_id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Izinkan semua kolom diisi secara massal (Mass Assignment)
    protected $guarded = [];

}

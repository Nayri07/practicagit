<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserves';

    protected $fillable = [
        'usuari_id',
        'ruta_id',
        'places_reservades',
        'estat'
    ];

    public function ruta()
    {
        return $this->belongsTo(Ruta::class, 'ruta_id');
    }

    public function usuari()
    {
        return $this->belongsTo(User::class, 'usuari_id');
    }
}

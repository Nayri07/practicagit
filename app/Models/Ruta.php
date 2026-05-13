<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    use HasFactory;

    protected $table = 'rutes';

    protected $fillable = [
        'usuari_id',
        'vehicle_id',
        'date_time',
        'origin',
        'destination',
        'seats',
        'seats_available',
        'price',
        'description'
    ];

    public function usuari()
    {
        return $this->belongsTo(User::class, 'usuari_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function parades()
    {
        return $this->hasMany(Parada::class, 'ruta_id');
    }

    public function reserves()
    {
        return $this->hasMany(Reserva::class, 'ruta_id');
    }
}

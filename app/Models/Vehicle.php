<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'usuari_id',
        'nom',
        'matricula',
        'places',
        'model',
        'any',
    ];

    public function usuari()
    {
        return $this->belongsTo(User::class, 'usuari_id');
    }
    public function rutes()
    {
        return $this->hasMany(Ruta::class);
    }

}

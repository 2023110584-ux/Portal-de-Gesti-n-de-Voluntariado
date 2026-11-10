<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    protected $fillable = ['titulo', 'descripcion', 'ubicacion', 'fecha'];

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}
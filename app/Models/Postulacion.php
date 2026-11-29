<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    protected $fillable = ['convocatoria_id', 'user_id', 'nombre', 'correo', 'motivo'];

    public function convocatoria()
    {
        return $this->belongsTo(Convocatoria::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'diagnostico_id',
        'medico_id',
        'duracion',
        'estado',
        'frecuencia_administracion'
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class);
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }

    public function medicamentos()
    {
        return $this->hasMany(Medicamento::class);
    }
}
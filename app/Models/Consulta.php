<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $table = 'consultas';
    protected $primaryKey = 'id_consulta';
    
    protected $fillable = [
        'id_cita',
        'id_enfermedad',
        'id_doctor',
        'diagnosis',
        'consultation_date'
    ];

    // Relación con medicamentos (usando el nombre correcto de la tabla)
    public function medicamentos()
    {
        return $this->belongsToMany(Medicamento::class, 'consulta_medicamentos', 'id_consulta', 'id_medicamento')
                    ->withPivot('quantity');
    }

    // Otras relaciones...
    public function cita()
    {
        return $this->belongsTo(Cita::class, 'id_cita');
    }

    public function enfermedad()
    {
        return $this->belongsTo(Enfermedad::class, 'id_enfermedad');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'id_doctor');
    }
}
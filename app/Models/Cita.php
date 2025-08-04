<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';
    protected $primaryKey = 'id_cita';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $dates = ['appointment_date'];

    protected $fillable = [
        'id_paciente',
        'id_doctor',
        'appointment_date',
        'status'
    ];

    protected $casts = [
        'appointment_date' => 'datetime:Y-m-d H:i:s',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'id_doctor')->with('user');
    }

    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'id_cita', 'id_cita');
    }

    public function consulta()
    {
        return $this->consultas();
    }
}
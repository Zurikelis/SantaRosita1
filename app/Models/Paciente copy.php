<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'pacientes';
    protected $primaryKey = 'id_paciente';
    public $incrementing=false;
    protected $keyType= 'integer';

     // Relación con el modelo User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
    
    // Relación con citas (opcional)
    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_paciente');
    }
}

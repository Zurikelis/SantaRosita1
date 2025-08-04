<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model // Cambia BaseModel por Model si no tienes BaseModel
{
    protected $table = 'doctors'; // Asegúrate que sea el nombre correcto de la tabla
    protected $primaryKey = 'id_doctor';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['id_usuario', 'especialty'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_doctor');
    }
}
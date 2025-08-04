<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enfermedad extends BaseModel
{
    protected $table = 'enfermedads'; // Nombre exacto de la tabla
    protected $primaryKey = 'id_enfermedad';
    public $incrementing = true;
    protected $keyType = 'integer';

    protected $upperCaseFields = ['name', 'description'];

    
    protected $fillable = [
        'name',
        'description'
    ];
}

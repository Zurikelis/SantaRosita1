<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends BaseModel
{
    protected $table = 'rols'; // Asegúrate que el nombre coincide con tu tabla
    protected $primaryKey = 'id_rol'; // Si tu clave primaria es 'id_rol'
    public $timestamps = false; // Si tu tabla no tiene campos created_at/updated_at

    protected $upperCaseFields = ['name'];

    protected $fillable = [
        'name'
    ];
}

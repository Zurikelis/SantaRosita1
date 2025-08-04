<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends BaseModel
{
    protected $table = 'medicamentos';
    protected $primaryKey = 'id_medicamento';
    public $incrementing=false;
    protected $keyType= 'integer';
protected $fillable = [
    'name',
    'description',
    'quantity'
];
protected $upperCaseFields = ['name', 'description'];

public function consultas()
{
    return $this->belongsToMany(Consulta::class, 'consulta_medicamentos', 'id_medicamento', 'id_consulta')
        ->withPivot('quantity', 'dosis', 'frecuencia', 'duracion', 'instrucciones');
}
}

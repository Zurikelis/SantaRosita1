<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultaMedicamentos extends Model
{
    use HasFactory;

    protected $table = 'consulta_medicamentos';
    protected $primaryKey = 'id_consulta_medicamento';

    protected $fillable = [
        'id_consulta',
        'id_medicamento',
        'quantity'
    ];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'id_consulta');
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class, 'id_medicamento');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotosTodos extends Model
{
    use HasFactory;
    protected $table = 'votos_todos'; // Nombre de la tabla en tu base de datos
    protected $primaryKey = 'id_votos';
    public $timestamps = false;
    protected $fillable = [
        'id_mesas','num_acta', 'C_Libre', 'C_Pdc','voto_valido', 'voto_blanco', 'voto_nulo'
    ];
    // public function recintos()
    // {
    //     return $this->belongsTo(MesasRecintos::class, 'id_mesas');
    // }
    public function mesaRecintos()
    {
        return $this->belongsTo(MesasRecintos::class, 'id_mesas', 'id_mesas');
    }
}

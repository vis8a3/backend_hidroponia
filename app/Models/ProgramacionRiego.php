<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramacionRiego extends Model
{
    use HasFactory;

    protected $table = 'programacion_riego';

    protected $fillable = [
        'cultivo_id',
        'fecha_programacion',
        'hora_inicio',
        'hora_fin',
        'duracion',
        'activo',
    ];

    protected $hidden = [   'created_at',
                            'updated_at'];

    protected $casts = [
                            'hora_inicio' => 'datetime:H:i',
                            'hora_fin' => 'datetime:H:i',
                            'activo' => 'boolean',
    ];
    public function cultivo()
    {
        return $this->belongsTo(Cultivo::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialEvento extends Model
{
    use HasFactory;

    protected $table = 'historial_eventos';

    protected $fillable = [ 'tipo',
                            'usuario_id',
                            'descripcion',
                            'fecha_hora',
    ];
    protected $hidden = [   'created_at',
                            'updated_at'
                        ];
    protected $casts = ['fecha_hora' => 'datetime'];

    // Relación con el usuario que generó el evento

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}



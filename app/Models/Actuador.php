<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actuador extends Model
{
    use HasFactory;

    protected $table = 'actuadores';
    protected $fillable = [ 'nombre',
                            'tipo',
                            'estado',
                            'ubicacion'
    ];
    protected $hidden = [   'created_at',
                            'updated_at'
    ];
    protected $casts = ['estado' => 'boolean'];

    public function getNombreAttribute($value)
    {
        return ucfirst($value);
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = strtolower($value);
    }
}


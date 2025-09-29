<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cultivo extends Model
{
    use HasFactory;

    protected $table = 'cultivos';
    protected $fillable = [ 'nombre',
                            'tipo',
                            'fecha_siembra',
                            'fecha_cosecha',
                            'estado',
                            'observaciones',
    ];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
                            'fecha_siembra' => 'date',
                            'fecha_cosecha' => 'date',
                        ];

    public function getNombreAttribute($value)
    {
        return ucfirst($value);
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = strtolower($value);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    // Tabla asociada
    protected $table = 'configuraciones';

    // Atributos asignables en masa
    protected $fillable = [
        'parametro',
        'valor_minimo',
        'valor_maximo',
        'unidad',
        'descripcion',
    ];

    // Atributos ocultos al serializar
    protected $hidden = ['created_at', 'updated_at'];

    // Tipos de datos casteados automáticamente
    protected $casts = [
        'valor_minimo' => 'decimal:2',
        'valor_maximo' => 'decimal:2',
    ];

    // Accesor para mostrar el parámetro en formato capitalizado
    public function getParametroAttribute($value)
    {
        return ucfirst($value);
    }

    // Mutador para almacenar el parámetro en minúsculas
    public function setParametroAttribute($value)
    {
        $this->attributes['parametro'] = strtolower($value);
    }
}

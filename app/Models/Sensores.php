<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Lectura;

class Sensores extends Model
{
    use HasFactory;

    protected $table = 'sensores';

    protected $fillable = [
        'nombre',
        'tipo',
        'valor_min',
        'valor_max',
        'ubicacion',
        'estado',
        'imagen_path',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    // Atributo personalizado para obtener la URL completa de la imagen
    protected $appends = ['imagen_url'];

    // Relación con lecturas
    public function lecturas()
    {
        return $this->hasMany(Lectura::class, 'sensor_id');
    }

    // Capitaliza el nombre al obtenerlo
    public function getNombreAttribute($value)
    {
        return ucfirst($value);
    }

    // Guarda el nombre en minúsculas
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = strtolower($value);
    }

    // Devuelve la URL completa de la imagen
    public function getImagenUrlAttribute()
    {
        return $this->imagen_path
            ? asset('storage/' . $this->imagen_path)
            : null;
    }
}

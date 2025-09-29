<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerta extends Model
{
    use HasFactory;

    protected $table = 'alertas';

    protected $fillable = [
        'sensor_id',
        'tipo',
        'mensaje',
        'resuelta',
        'fecha_hora',
    ];
    protected $hidden = [   'created_at',
                            'updated_at'
    ];
    protected $casts = [
        'resuelta' => 'boolean',
        'fecha_hora' => 'datetime',
    ];
    public function getMensajeAttribute($value)
    {
        return ucfirst($value);
    }

    public function setMensajeAttribute($value)
    {
        $this->attributes['mensaje'] = strtolower($value);
    }
    public function sensor()
    {
        return $this->belongsTo(Sensores::class, 'sensor_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lectura extends Model
{
    Use HasFactory;

    protected $table = 'lecturas';

    protected $fillable = [
        'sensor_id',
        'valor',
        'unidad',
        'fecha_lectura',
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensores::class, 'sensor_id');
    }
}

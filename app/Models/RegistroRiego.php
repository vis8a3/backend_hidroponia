<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroRiego extends Model
{
    use HasFactory;

    protected $table = 'registros_riego';

    protected $fillable = [
        'cultivo_id',
        'fecha_hora',
        'tipo',
        'duracion',
        'cantidad_agua',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = ['fecha_riego' => 'datetime'];

    public function cultivo()
    {
        return $this->belongsTo(Cultivo::class);
    }
}

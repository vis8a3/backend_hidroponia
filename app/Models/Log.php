<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    protected $table = 'logs';

    protected $fillable = [
        'usuario_id',
        'accion',
        'descripcion',
        'ip',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    //protected $casts = ['fecha' => 'datetime'];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}

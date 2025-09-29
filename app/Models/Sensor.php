<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sensor extends Model
{
    use HasFactory;
    protected $fillable = ['temperatura_dht', 'humedad_dht','temperatura_ds18b20','ph'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'studen';

    protected $fillable = [
        'nombre', 
        'correo'
    ];
}

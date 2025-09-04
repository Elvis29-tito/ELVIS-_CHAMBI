<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Estudiante extends Model
{
    use HasFactory;

    // Campos que se pueden insertar/actualizar
    protected $fillable = [
        'nombres',
        'apellidos',
        'ci',
        'edad',
        'fecha_nacimiento',
        'estado',
        'email',
    ];
}

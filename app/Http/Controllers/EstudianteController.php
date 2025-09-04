<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestEstudiante;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    /**
     * Mostrar una lista de todos los estudiantes.
     */
    public function index()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes.index', compact('estudiantes'));
    }

    /**
     * Mostrar el formulario para crear un nuevo estudiante.
     */
    public function create()
    {
        return view('estudiantes.create');
    }

    /**
     * Almacenar un nuevo estudiante en la base de datos.
     */
    public function store(RequestEstudiante $request)
    {
    
        // Crear estudiante usando solo los datos validados
        Estudiante::create($request->all());

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante creado correctamente.');
    }
}  
<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class estudianteController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studen = Estudiante::all();
        return view('index', compact('studen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('estudiantes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Estudiante::create([
            'nombre'=>$request->nombre,
            'correo'=>$request->correo
        ]);
        return redirect('index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Estudiante $estudiante)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estudiante $estudiante)
    {
        return view('estudiantes/edit', compact('estudiante'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $estudiante->nombre = $request->nombre;
        $estudiante->correo = $request->correo;

        $estudiante -> save();

        return redirect('index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect('index');
    }
}

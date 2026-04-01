<?php

namespace App\Http\Controllers\docentes;

class DocentesController
{
    public function index()
    {         return response()->json([
             'data' => [
                 ['id' => 1, 'nombre' => 'Dr. Juan Pérez', 'departamento' => 'Matemáticas', 'email' => ''],
        ]
        ]);
    }
}

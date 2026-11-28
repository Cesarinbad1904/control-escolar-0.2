<?php

namespace App\Controllers;

use App\Models\EscuelaModel;

class Home extends BaseController
{
    public function index(): string
    {
        $escuelaModel = new EscuelaModel();
        $escuela      = $escuelaModel->first();

        $data = [
            'titulo'  => 'Sistema de Control Escolar',
            'escuela' => $escuela,
        ];

        return view('portada', $data);
    }
}

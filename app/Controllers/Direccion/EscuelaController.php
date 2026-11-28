<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;
use App\Models\EscuelaModel;

class EscuelaController extends BaseController
{
    public function index()
    {
        $escuelaModel = new EscuelaModel();
        $escuela = $escuelaModel->first();

        // Si aún no existe ningún registro en la tabla escuela, creamos el registro inicial
        if (!$escuela) {
            $escuelaModel->insert([
                'nombre'           => 'NOMBRE DE LA ESCUELA',
                'cct'              => '15EPR0000A',
                'turno'            => 'MATUTINO',
                'nombre_director'  => 'NOMBRE DEL DIRECTOR',
                'calle_num'        => 'CALLE Y NÚMERO',
                'colonia'          => 'COLONIA',
                'municipio'        => 'TEXCOCO',
                'telefono'         => '5950000000',
                'email'            => 'miescuela@servidor.com',
                'ciclo_escolar'    => '2026-2027',
                'fecha_referencia' => '2026-09-01',
            ]);
            $escuela = $escuelaModel->first();
        }

        $data = [
            'titulo'  => 'Configuración de Datos de la Escuela',
            'escuela' => $escuela,
        ];

        return view('direccion/escuela/index', $data);
    }

    public function actualizar()
    {
        $rules = [
            'nombre'           => 'required|max_length[50]',
            'cct'              => 'required|max_length[12]',
            'turno'            => 'required|max_length[20]',
            'nombre_director'  => 'required|max_length[50]',
            'calle_num'        => 'required|max_length[100]',
            'colonia'          => 'required|max_length[100]',
            'municipio'        => 'required|max_length[50]',
            'telefono'         => 'required|exact_length[10]|numeric',
            'email'            => 'required|valid_email|max_length[50]',
            'ciclo_escolar'    => 'required|max_length[20]',
            'fecha_referencia' => 'required|valid_date[Y-m-d]',
        ];

        $messages = [
            'telefono' => [
                'exact_length' => 'El teléfono de la escuela debe contener exactamente 10 dígitos.',
                'numeric'      => 'El teléfono solo debe contener números.',
            ],
            'fecha_referencia' => [
                'required'   => 'La fecha de referencia para cálculo de edad es obligatoria.',
                'valid_date' => 'Ingresa una fecha de referencia válida.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $escuelaModel = new EscuelaModel();
        $escuela      = $escuelaModel->first();

        $mayus = fn($campo) => mb_strtoupper(trim($this->request->getPost($campo) ?? ''));

        $datos = [
            'nombre'           => mb_substr($mayus('nombre'), 0, 50),
            'cct'              => strtoupper(trim($this->request->getPost('cct'))),
            'turno'            => $mayus('turno'),
            'nombre_director'  => mb_substr($mayus('nombre_director'), 0, 50),
            'calle_num'        => $mayus('calle_num'),
            'colonia'          => $mayus('colonia'),
            'municipio'        => $mayus('municipio'),
            'telefono'         => trim($this->request->getPost('telefono')),
            'email'            => strtolower(trim($this->request->getPost('email'))),
            'ciclo_escolar'    => trim($this->request->getPost('ciclo_escolar')),
            'fecha_referencia' => $this->request->getPost('fecha_referencia'),
        ];

        if ($escuela) {
            $escuelaModel->update($escuela->id_escuela, $datos);
        } else {
            $escuelaModel->insert($datos);
        }

        return redirect()->to(base_url('direccion/escuela'))
                         ->with('success', 'Los datos institucionales y parámetros del ciclo escolar se guardaron correctamente.');
    }
}

<?php

namespace App\Controllers\Docentes;

use App\Controllers\BaseController;
use App\Models\DocenteModel;

class PerfilController extends BaseController
{
    public function index()
    {
        $docenteModel = new DocenteModel();
        $idDocente    = session()->get('id_docente');

        $docente = $docenteModel->find($idDocente);

        if (!$docente) {
            return redirect()->to(base_url('docentes/logout'));
        }

        $data = [
            'titulo'  => 'Mi Expediente y Perfil',
            'docente' => $docente,
        ];

        return view('docentes/perfil/index', $data);
    }

    

    public function actualizarDatos()
    {
        $idDocente    = session()->get('id_docente');
        $docenteModel = new DocenteModel();

        // Reglas de validación
        $reglas = [
            'nombre'   => 'required|max_length[50]',
            'curp'     => 'permit_empty|exact_length[18]',
            'rfc'      => 'permit_empty|min_length[12]|max_length[13]',
            'cp'       => 'permit_empty|exact_length[5]|numeric',
            'tel_fijo' => 'permit_empty|exact_length[10]|numeric',
            'tel_cel'  => 'permit_empty|exact_length[10]|numeric',
            'email'    => 'permit_empty|valid_email|max_length[50]',
            'tel_fam_1'=> 'permit_empty|exact_length[10]|numeric',
            'tel_fam_2'=> 'permit_empty|exact_length[10]|numeric',
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Helper para fechas opcionales (si viene vacía guardar NULL)
        $fechaONull = fn($campo) => !empty($this->request->getPost($campo)) ? $this->request->getPost($campo) : null;
        $mayus      = fn($campo) => mb_strtoupper(trim($this->request->getPost($campo) ?? ''));

        // Solo permitimos actualizar datos personales, emergencia y profesionales (NUNCA grado, grupo, salon ni activo)
        $datosActualizar = [
            'nombre'              => mb_substr($mayus('nombre'), 0, 50),
            'curp'                => strtoupper(trim($this->request->getPost('curp') ?? '')),
            'estado_civil'        => $mayus('estado_civil'),
            'direccion'           => $mayus('direccion'),
            'localidad'           => $mayus('localidad'),
            'municipio'           => $mayus('municipio'),
            'cp'                  => trim($this->request->getPost('cp') ?? ''),
            'tel_fijo'            => trim($this->request->getPost('tel_fijo') ?? ''),
            'tel_cel'             => trim($this->request->getPost('tel_cel') ?? ''),
            'email'               => strtolower(trim($this->request->getPost('email') ?? '')),

            // Familiares emergencia
            'nombre_fam_1'        => $mayus('nombre_fam_1'),
            'parent_fam_1'        => $mayus('parent_fam_1'),
            'tel_fam_1'           => trim($this->request->getPost('tel_fam_1') ?? ''),
            'nombre_fam_2'        => $mayus('nombre_fam_2'),
            'parent_fam_2'        => $mayus('parent_fam_2'),
            'tel_fam_2'           => trim($this->request->getPost('tel_fam_2') ?? ''),

            // Datos profesionales
            'categoria'           => $mayus('categoria'),
            'estado_categoria'    => $mayus('estado_categoria'),
            'num_plaza_1'         => strtoupper(trim($this->request->getPost('num_plaza_1') ?? '')),
            'fec_ing_p1'          => $fechaONull('fec_ing_p1'),
            'num_plaza_2'         => strtoupper(trim($this->request->getPost('num_plaza_2') ?? '')),
            'fec_ing_p2'          => $fechaONull('fec_ing_p2'),
            'clave_issemym'       => strtoupper(trim($this->request->getPost('clave_issemym') ?? '')),
            'rfc'                 => strtoupper(trim($this->request->getPost('rfc') ?? '')),
            'preparacion_inicial' => $mayus('preparacion_inicial'),
            'grado_estudios'      => $mayus('grado_estudios'),
            'fec_gem'             => $fechaONull('fec_gem'),
            'fec_ing_funcion'     => $fechaONull('fec_ing_funcion'),
            'anios_servicio'      => trim($this->request->getPost('anios_servicio') ?? ''),
            'clave_sp'            => strtoupper(trim($this->request->getPost('clave_sp') ?? '')),
            'inic_carr_mag'       => in_array($this->request->getPost('inic_carr_mag'), ['SI', 'NO']) ? $this->request->getPost('inic_carr_mag') : 'NO',
            'fec_cm'              => $fechaONull('fec_cm'),
            'num_dic_cm'          => strtoupper(trim($this->request->getPost('num_dic_cm') ?? '')),
            'nivel'               => $mayus('nivel'),
            'vertiente'           => $mayus('vertiente'),
        ];

        $docenteModel->update($idDocente, $datosActualizar);

        // Actualizar nombre en sesión por si lo modificó
        session()->set('docente_nombre', $datosActualizar['nombre']);

        return redirect()->to(base_url('docentes/mi-perfil'))
                         ->with('success', 'Tus datos personales y profesionales se actualizaron correctamente.');
    }




    public function actualizarPassword()
    {
        $idDocente    = session()->get('id_docente');
        $docenteModel = new DocenteModel();

        $reglas = [
            'password_actual'    => 'required',
            'password_nueva'     => 'required|min_length[6]',
            'password_confirmar' => 'required|matches[password_nueva]',
        ];

        $mensajes = [
            'password_actual'    => ['required' => 'Debes ingresar tu contraseña actual.'],
            'password_nueva'     => [
                'required'   => 'Debes ingresar una nueva contraseña.',
                'min_length' => 'La nueva contraseña debe tener al menos 6 caracteres.',
            ],
            'password_confirmar' => [
                'required' => 'Confirma tu nueva contraseña.',
                'matches'  => 'La confirmación no coincide con la nueva contraseña.',
            ],
        ];

        if (!$this->validate($reglas, $mensajes)) {
            return redirect()->to(base_url('docentes/mi-perfil#seguridad'))
                             ->with('errors_pass', $this->validator->getErrors());
        }

        $docente = $docenteModel->find($idDocente);
        $passActual = $this->request->getPost('password_actual');

        if (!password_verify($passActual, $docente->password)) {
            return redirect()->to(base_url('docentes/mi-perfil#seguridad'))
                             ->with('errors_pass', ['password_actual' => 'La contraseña actual es incorrecta.']);
        }

        // El callback beforeUpdate de DocenteModel encriptará automáticamente 'password'
        $docenteModel->update($idDocente, [
            'password' => $this->request->getPost('password_nueva'),
        ]);

        return redirect()->to(base_url('docentes/mi-perfil#seguridad'))
                         ->with('success_pass', 'Tu contraseña ha sido actualizada exitosamente.');
    }
}

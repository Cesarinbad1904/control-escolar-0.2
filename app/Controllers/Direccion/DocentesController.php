<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;
use App\Models\DocenteModel;

class DocentesController extends BaseController
{


    public function index()
    {
        $docenteModel = new DocenteModel();
        $busqueda = $this->request->getGet('q');

        if (!empty($busqueda)) {
            $docenteModel->groupStart()
                ->like('nombre', $busqueda)
                ->orLike('usuario', $busqueda)
                ->orLike('curp', $busqueda)
            ->groupEnd();
        }

        // Ordenar primero por activos, luego por grado y grupo
        $docentes = $docenteModel
            ->orderBy('activo', 'ASC') // 'SI' antes que 'NO'
            ->orderBy('grado', 'ASC')
            ->orderBy('grupo', 'ASC')
            ->orderBy('nombre', 'ASC')
            ->findAll();

        $data = [
            'titulo'   => 'Plantilla Docente',
            'docentes' => $docentes,
            'busqueda' => $busqueda,
        ];

        return view('direccion/docentes/index', $data);
    }



    public function guardar()
{
    helper('grupos');

    $rules = [
        'nombre'   => 'required|max_length[50]',
        'usuario'  => 'required|min_length[4]|max_length[50]|is_unique[docentes.usuario]',
        'password' => 'required|min_length[6]',
        'grado'    => 'permit_empty|max_length[1]',
        'grupo'    => 'permit_empty|max_length[15]',
        'salon'    => 'permit_empty|max_length[2]',
    ];

    $messages = [
        'usuario' => [
            'is_unique' => 'Ese nombre de usuario ya está en uso por otro docente.',
        ],
    ];

    if (! $this->validate($rules, $messages)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $grupo = normalizar_grupo($this->request->getPost('grupo'));

    if (! grupo_es_valido($grupo)) {
        return redirect()->back()->withInput()->with('errors', [
            'grupo' => 'El grupo seleccionado no está permitido para esta escuela.'
        ]);
    }

    $docenteModel = new DocenteModel();

    $docenteModel->insert([
        'nombre'   => mb_strtoupper(trim((string) $this->request->getPost('nombre'))),
        'usuario'  => strtolower(trim((string) $this->request->getPost('usuario'))),
        'password' => $this->request->getPost('password'), // DocenteModel lo encripta automáticamente
        'grado'    => trim((string) ($this->request->getPost('grado') ?? '')),
        'grupo'    => $grupo,
        'salon'    => mb_strtoupper(trim((string) ($this->request->getPost('salon') ?? ''))),
        'activo'   => 'SI',
    ]);

    return redirect()->to(base_url('direccion/docentes'))
                     ->with('success', 'Docente registrado correctamente. Ya puede iniciar sesión y completar su expediente.');
}



   public function actualizarAsignacion()
{
    helper('grupos');

    $idDocente    = (int) $this->request->getPost('id_docente');
    $docenteModel = new DocenteModel();
    $docente      = $docenteModel->find($idDocente);

    if (! $docente) {
        return redirect()->back()->with('error', 'El docente seleccionado no existe.');
    }

    $rules = [
        'id_docente' => 'required|is_natural_no_zero',
        'usuario'    => "required|min_length[4]|max_length[50]|is_unique[docentes.usuario,id_docente,{$idDocente}]",
        'grado'      => 'permit_empty|max_length[1]',
        'grupo'      => 'permit_empty|max_length[15]',
        'salon'      => 'permit_empty|max_length[2]',
        'activo'     => 'permit_empty|in_list[SI,NO]',
    ];

    $messages = [
        'usuario' => [
            'required'   => 'El nombre de usuario es obligatorio.',
            'min_length' => 'El nombre de usuario debe tener al menos 4 caracteres.',
            'is_unique'  => 'Ese nombre de usuario ya está en uso por otro docente.',
        ],
    ];

    if (! $this->validate($rules, $messages)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $grupo = normalizar_grupo($this->request->getPost('grupo'));

    if (! grupo_es_valido($grupo)) {
        return redirect()->back()->withInput()->with('error', 'El grupo seleccionado no está permitido para esta escuela.');
    }

    $usuarioLimpio = strtolower(trim((string) $this->request->getPost('usuario')));
    $activo = in_array($this->request->getPost('activo'), ['SI', 'NO'], true)
        ? $this->request->getPost('activo')
        : 'SI';

    // Asegúrate de incluir 'usuario' en $allowedFields de DocenteModel
    $docenteModel->update($idDocente, [
        'usuario' => $usuarioLimpio,
        'grado'   => trim((string) ($this->request->getPost('grado') ?? '')),
        'grupo'   => $grupo,
        'salon'   => mb_strtoupper(trim((string) ($this->request->getPost('salon') ?? ''))),
        'activo'  => $activo,
    ]);

    return redirect()->to(base_url('direccion/docentes'))
                     ->with('success', "Se actualizó el acceso y asignación de {$docente->nombre} (usuario: {$usuarioLimpio}).");
}
    


    public function resetPassword()
    {
        $idDocente = $this->request->getPost('id_docente');
        $nuevaPass = $this->request->getPost('nueva_password');

        if (empty($nuevaPass) || strlen($nuevaPass) < 6) {
            return redirect()->back()->with('error', 'La nueva contraseña debe tener al menos 6 caracteres.');
        }

        $docenteModel = new DocenteModel();
        $docente = $docenteModel->find($idDocente);

        if (!$docente) {
            return redirect()->back()->with('error', 'El docente seleccionado no existe.');
        }

        $docenteModel->update($idDocente, [
            'password' => $nuevaPass, // DocenteModel aplica password_hash automáticamente
        ]);

        return redirect()->to(base_url('direccion/docentes'))
                         ->with('success', "Contraseña restablecida correctamente para {$docente->nombre}.");
    }


    public function ver($idDocente)
    {
        $docenteModel = new DocenteModel();
        $docente = $docenteModel->find($idDocente);

        if (!$docente) {
            return redirect()->to(base_url('direccion/docentes'))
                             ->with('error', 'El expediente del docente no fue encontrado.');
        }

        $data = [
            'titulo'  => 'Expediente del Docente',
            'docente' => $docente,
        ];

        return view('direccion/docentes/ver', $data);
    }


        public function eliminar()
    {
        $idDocente = $this->request->getPost('id_docente');
        $docenteModel = new DocenteModel();
        $docente = $docenteModel->find($idDocente);

        if (!$docente) {
            return redirect()->back()->with('error', 'El docente seleccionado no existe.');
        }

        $nombreEliminado = $docente->nombre;
        $docenteModel->delete($idDocente);

        return redirect()->to(base_url('direccion/docentes'))
                         ->with('success', "Se eliminó a {$nombreEliminado} de la plantilla docente.");
    }

}

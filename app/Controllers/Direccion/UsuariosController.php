<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;
use App\Models\UsuarioDireccionModel;

class UsuariosController extends BaseController
{

    public function index()
    {
        $usuarioModel = new UsuarioDireccionModel();
        $usuarios     = $usuarioModel->orderBy('activo', 'ASC')->orderBy('id_usuario', 'ASC')->findAll();

        $data = [
            'titulo'   => 'Usuarios Administrativos',
            'usuarios' => $usuarios,
        ];

        return view('direccion/usuarios/index', $data);
    }


    public function guardar()
    {
        $rules = [
            'nombre'   => 'required|max_length[80]',
            'cargo'    => 'required|max_length[50]',
            'email'    => 'permit_empty|valid_email|max_length[80]',
            'usuario'  => 'required|min_length[4]|max_length[50]|is_unique[usuarios_direccion.usuario]',
            'password' => 'required|min_length[6]',
        ];

        $messages = [
            'usuario' => [
                'is_unique' => 'Ese nombre de usuario administrativo ya existe.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usuarioModel = new UsuarioDireccionModel();

        $usuarioModel->insert([
            'nombre'   => mb_strtoupper(trim($this->request->getPost('nombre'))),
            'cargo'    => mb_strtoupper(trim($this->request->getPost('cargo'))),
            'email'    => strtolower(trim($this->request->getPost('email') ?? '')),
            'usuario'  => strtolower(trim($this->request->getPost('usuario'))),
            'password' => $this->request->getPost('password'), // UsuarioDireccionModel lo encripta automáticamente
            'activo'   => 'SI',
        ]);

        return redirect()->to(base_url('direccion/usuarios'))
                         ->with('success', 'Usuario administrativo registrado correctamente.');
    }


    public function editar()
    {
        $idUsuario    = (int) $this->request->getPost('id_usuario');
        $usuarioModel = new UsuarioDireccionModel();
        $registro     = $usuarioModel->find($idUsuario);

        if (!$registro) {
            return redirect()->back()->with('error', 'El usuario seleccionado no existe.');
        }

        $rules = [
            'nombre'  => 'required|max_length[80]',
            'cargo'   => 'required|max_length[50]',
            'email'   => 'permit_empty|valid_email|max_length[80]',
            'usuario' => "required|min_length[4]|max_length[50]|is_unique[usuarios_direccion.usuario,id_usuario,{$idUsuario}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $activo = in_array($this->request->getPost('activo'), ['SI', 'NO']) ? $this->request->getPost('activo') : 'SI';

        // Protección: evitar que el usuario en sesión desactive su propia cuenta
        if ($idUsuario === (int) session()->get('id_usuario_direccion') && $activo === 'NO') {
            return redirect()->back()->with('error', 'No puedes desactivar tu propia cuenta mientras tienes la sesión iniciada.');
        }

        $datosActualizar = [
            'nombre'  => mb_strtoupper(trim($this->request->getPost('nombre'))),
            'cargo'   => mb_strtoupper(trim($this->request->getPost('cargo'))),
            'email'   => strtolower(trim($this->request->getPost('email') ?? '')),
            'usuario' => strtolower(trim($this->request->getPost('usuario'))),
            'activo'  => $activo,
        ];

        $usuarioModel->update($idUsuario, $datosActualizar);

        // Si editó su propia cuenta, reflejar los cambios en la sesión activa
        if ($idUsuario === (int) session()->get('id_usuario_direccion')) {
            session()->set([
                'direccion_nombre'  => $datosActualizar['nombre'],
                'direccion_cargo'   => $datosActualizar['cargo'],
                'direccion_usuario' => $datosActualizar['usuario'],
            ]);
        }

        return redirect()->to(base_url('direccion/usuarios'))
                         ->with('success', "Datos actualizados para {$datosActualizar['nombre']}.");
    }


    public function cambiarPassword()
    {
        $idUsuario    = (int) $this->request->getPost('id_usuario');
        $nuevaPass    = $this->request->getPost('nueva_password');
        $confirmaPass = $this->request->getPost('confirmar_password');

        if (empty($nuevaPass) || strlen($nuevaPass) < 6) {
            return redirect()->back()->with('error', 'La nueva contraseña debe tener al menos 6 caracteres.');
        }

        if ($nuevaPass !== $confirmaPass) {
            return redirect()->back()->with('error', 'La confirmación de contraseña no coincide.');
        }

        $usuarioModel = new UsuarioDireccionModel();
        $registro     = $usuarioModel->find($idUsuario);

        if (!$registro) {
            return redirect()->back()->with('error', 'El usuario seleccionado no existe.');
        }

        // UsuarioDireccionModel aplica password_hash() automáticamente en beforeUpdate
        $usuarioModel->update($idUsuario, [
            'password' => $nuevaPass,
        ]);

        return redirect()->to(base_url('direccion/usuarios'))
                         ->with('success', "Contraseña actualizada correctamente para {$registro->nombre}.");
    }

    

    public function eliminar()
    {
        $idUsuario = (int) $this->request->getPost('id_usuario');

        // Protección: impedir que el usuario elimine su propia cuenta en uso
        if ($idUsuario === (int) session()->get('id_usuario_direccion')) {
            return redirect()->back()->with('error', 'No puedes eliminar la cuenta con la que estás conectado actualmente.');
        }

        $usuarioModel = new UsuarioDireccionModel();
        $registro     = $usuarioModel->find($idUsuario);

        if (!$registro) {
            return redirect()->back()->with('error', 'El usuario seleccionado no existe.');
        }

        $nombreEliminado = $registro->nombre;
        $usuarioModel->delete($idUsuario);

        return redirect()->to(base_url('direccion/usuarios'))
                         ->with('success', "Se eliminó la cuenta administrativa de {$nombreEliminado}.");
    }
}

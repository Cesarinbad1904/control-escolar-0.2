<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;
use App\Models\UsuarioDireccionModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Si ya tiene sesión activa como dirección, enviarlo directo al dashboard
        if (session()->get('direccion_logged_in') && session()->get('rol') === 'direccion') {
            return redirect()->to(base_url('direccion/panel'));
        }

        return view('direccion/login');
    }



    public function autenticar()
    {
        $rules = [
            'usuario'  => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[4]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Por favor ingresa tu usuario y contraseña.');
        }

        $usuario  = trim($this->request->getPost('usuario'));
        $password = $this->request->getPost('password');

        $usuarioModel = new UsuarioDireccionModel();
        $admin = $usuarioModel->where('usuario', $usuario)->first();

        // 1. Verificar existencia del usuario y contraseña encriptada
        if (!$admin || !password_verify($password, $admin->password)) {
            return redirect()->back()->withInput()->with('error', 'Usuario o contraseña incorrectos.');
        }

        // 2. Verificar que la cuenta esté activa
        if ($admin->activo !== 'SI') {
            return redirect()->back()->withInput()->with('error', 'Esta cuenta administrativa está desactivada.');
        }

        // 3. Regenerar sesión por seguridad y guardar variables de Dirección
        session()->regenerate();
        session()->set([
            'id_usuario_direccion' => $admin->id_usuario,
            'direccion_nombre'     => $admin->nombre,
            'direccion_cargo'      => $admin->cargo,
            'direccion_usuario'    => $admin->usuario,
            'rol'                  => 'direccion',
            'direccion_logged_in'  => true,
        ]);

        return redirect()->to(base_url('direccion/panel'));
    }

    

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('direccion/login'))
                         ->with('success', 'Has cerrado sesión correctamente.');
    }
}

<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class DireccionAuthFilter implements FilterInterface
{
    
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->get('direccion_logged_in') || $session->get('rol') !== 'direccion') {
            return redirect()->to(base_url('direccion/login'))
                             ->with('error', 'Debes iniciar sesión como personal directivo para acceder a este módulo.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se requiere acción posterior
    }
}

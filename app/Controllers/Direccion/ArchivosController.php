<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;
use App\Models\ArchivoCompartidoModel;

class ArchivosController extends BaseController
{
    public function index()
    {
        $estadoFiltro = $this->request->getGet('estado');
        $model        = new ArchivoCompartidoModel();

        return view('direccion/archivos/index', [
            'titulo'       => 'Archivos compartidos por docentes',
            'archivos'     => $model->listarParaDireccion($estadoFiltro),
            'estadoFiltro' => in_array($estadoFiltro, ['pendiente', 'revisado'], true) ? $estadoFiltro : '',
        ]);
    }


    public function descargar(int $idArchivo)
    {
        $model   = new ArchivoCompartidoModel();
        $archivo = $model->find($idArchivo);

        if (! $archivo) {
            return redirect()->to(site_url('direccion/archivos'))->with('error', 'El registro del archivo no existe.');
        }

        $rutaCompleta = WRITEPATH . 'uploads/compartidos_direccion/' . $archivo->nombre_archivo;

        if (! is_file($rutaCompleta)) {
            return redirect()->to(site_url('direccion/archivos'))->with('error', 'El archivo físico no se encontró en el servidor.');
        }

        return $this->response->download($rutaCompleta, null)->setFileName($archivo->nombre_original);
    }
    

    public function marcarRevisado(int $idArchivo)
    {
        $model   = new ArchivoCompartidoModel();
        $archivo = $model->find($idArchivo);

        if (! $archivo) {
            return redirect()->to(site_url('direccion/archivos'))->with('error', 'El archivo no existe.');
        }

        $nuevoEstado = $archivo->estado === 'revisado' ? 'pendiente' : 'revisado';

        $model->update($idArchivo, [
            'estado'      => $nuevoEstado,
            'revisado_at' => $nuevoEstado === 'revisado' ? date('Y-m-d H:i:s') : null,
        ]);

        $msg = $nuevoEstado === 'revisado'
            ? 'Archivo marcado como revisado.'
            : 'Archivo devuelto a estado pendiente.';

        return redirect()->to(site_url('direccion/archivos'))->with('success', $msg);
    }
}
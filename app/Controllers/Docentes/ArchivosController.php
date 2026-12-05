<?php

namespace App\Controllers\Docentes;

use App\Controllers\BaseController;
use App\Models\ArchivoCompartidoModel;

class ArchivosController extends BaseController
{
    public function index()
    {
        $idDocente = (int) session()->get('id_docente');
        $model     = new ArchivoCompartidoModel();

        return view('docentes/archivos/index', [
            'titulo'   => 'Compartir archivos con Dirección',
            'archivos' => $model->listarPorDocente($idDocente),
        ]);
    }
    

    public function subir()
    {
        $rules = [
            'titulo'  => 'required|min_length[3]|max_length[150]',
            'archivo' => [
                'label' => 'Archivo',
                'rules' => 'uploaded[archivo]'
                    . '|max_size[archivo,5120]' // <--- Aquí el tamaño máximo (en KILOBYTES: 10240 KB = 10 MB | 5 MB = 5120)
                    . '|ext_in[archivo,pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('archivo');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'No se pudo procesar el archivo seleccionado.');
        }

        $uploadPath = WRITEPATH . 'uploads/compartidos_direccion';
        if (! is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $nombreSeguro = $file->getRandomName();
        $mimeType     = $file->getClientMimeType();
        $nombreOrig   = $file->getClientName();
        $tamano       = $file->getSize();

        $file->move($uploadPath, $nombreSeguro);

        $model = new ArchivoCompartidoModel();
        $model->insert([
            'id_docente'      => (int) session()->get('id_docente'),
            'titulo'          => trim((string) $this->request->getPost('titulo')),
            'descripcion'     => trim((string) $this->request->getPost('descripcion')) ?: null,
            'nombre_original' => $nombreOrig,
            'nombre_archivo'  => $nombreSeguro,
            'mime_type'       => $mimeType,
            'tamano_bytes'    => $tamano,
            'estado'          => 'pendiente',
        ]);

        return redirect()->to(site_url('docentes/archivos'))->with('success', 'Archivo enviado a Dirección Escolar correctamente.');
    }

    public function eliminar(int $idArchivo)
    {
        $idDocente = (int) session()->get('id_docente');
        $model     = new ArchivoCompartidoModel();
        $archivo   = $model->find($idArchivo);

        if (! $archivo || (int) $archivo->id_docente !== $idDocente) {
            return redirect()->to(site_url('docentes/archivos'))->with('error', 'No tienes permiso para eliminar este archivo o no existe.');
        }

        if ($archivo->estado === 'revisado') {
            return redirect()->to(site_url('docentes/archivos'))->with('error', 'No puedes eliminar un archivo que ya fue marcado como revisado por Dirección.');
        }

        $rutaCompleta = WRITEPATH . 'uploads/compartidos_direccion/' . $archivo->nombre_archivo;
        if (is_file($rutaCompleta)) {
            @unlink($rutaCompleta);
        }

        $model->delete($idArchivo);

        return redirect()->to(site_url('docentes/archivos'))->with('success', 'Archivo eliminado correctamente.');
    }
}
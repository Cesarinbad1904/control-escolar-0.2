<?php

namespace App\Controllers\Consulta;

use App\Controllers\BaseController;

class CalificacionesController extends BaseController
{
    public function index()
    {
        return view('consulta/buscar_curp');
    }
    

    public function buscar()
    {
        $curp = strtoupper(trim($this->request->getPost('curp') ?? ''));

        // Validación básica de longitud de CURP (18 caracteres)
        if (strlen($curp) !== 18) {
            return redirect()->back()->withInput()->with('error', 'La CURP debe contener exactamente 18 caracteres.');
        }

        $db = \Config\Database::connect();

        // Consultar alumno y sus calificaciones mediante LEFT JOIN
        $alumno = $db->table('alumnos_inscritos a')
            ->select('a.id_alumno, a.curp, a.nombre_alumno, a.primer_apellido_alumno, a.segundo_apellido_alumno, a.grado, a.grupo, a.mov_f, c.*')
            ->join('calificaciones c', 'c.id_alumno = a.id_alumno', 'left')
            ->where('a.curp', $curp)
            ->get()
            ->getRowArray();

        if (!$alumno) {
            return redirect()->back()->withInput()->with('error', 'No se encontró ningún alumno inscrito con la CURP proporcionada.');
        }

        // Verificar si tiene registro en tabla calificaciones
        if (empty($alumno['id_calif'])) {
            return redirect()->back()->withInput()->with('error', 'El alumno está inscrito, pero aún no cuenta con boleta generada.');
        }

        // Registrar fecha de última consulta por el padre de familia
        $db->table('calificaciones')
            ->where('id_calif', $alumno['id_calif'])
            ->update(['fecha_ultima_vista' => date('Y-m-d')]);

        // Calcular promedios por campo formativo
        $promedios = [
            'lenguajes' => round(($alumno['asig_101'] + $alumno['asig_201'] + $alumno['asig_301']) / 3, 1),
            'saberes'   => round(($alumno['asig_102'] + $alumno['asig_202'] + $alumno['asig_302']) / 3, 1),
            'etica'     => round(($alumno['asig_103'] + $alumno['asig_203'] + $alumno['asig_303']) / 3, 1),
            'humano'    => round(($alumno['asig_104'] + $alumno['asig_204'] + $alumno['asig_304']) / 3, 1),
        ];

        $promedios['final'] = round(array_sum($promedios) / 4, 1);

        return view('consulta/boleta_alumno', [
            'alumno'    => $alumno,
            'promedios' => $promedios,
        ]);
    }
}

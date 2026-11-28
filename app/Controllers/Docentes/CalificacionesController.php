<?php

namespace App\Controllers\Docentes;

use App\Controllers\BaseController;

class CalificacionesController extends BaseController
{

/**
     * Evalúa si el docente logueado tiene permitido capturar en el periodo indicado
     * combinando su regla individual ('GLOBAL', 'HABILITADO', 'BLOQUEADO') con la global de la escuela.
     */
    private function puedeCapturarPeriodo(int $idDocente, int $periodo): array
    {
        $db = \Config\Database::connect();

        $docente = $db->table('docentes')
            ->select('permiso_captura')
            ->where('id_docente', $idDocente)
            ->get()
            ->getRow();

        $reglaDocente = $docente->permiso_captura ?? 'GLOBAL';

        if ($reglaDocente === 'BLOQUEADO') {
            return [
                'permitido' => false,
                'motivo'    => 'Tu acceso para captura de calificaciones se encuentra suspendido temporalmente por Dirección Escolar.',
            ];
        }

        if ($reglaDocente === 'HABILITADO') {
            return [
                'permitido' => true,
                'motivo'    => 'Tienes una prórroga especial habilitada por Dirección Escolar.',
            ];
        }

        // Regla GLOBAL: verificar si el trimestre está abierto en la tabla 'escuela'
        $campoEscuela = "captura_p{$periodo}";
        $escuela = $db->table('escuela')
            ->select('captura_p1, captura_p2, captura_p3')
            ->get()
            ->getRow();

        $abiertoGlobal = ($escuela && ($escuela->$campoEscuela ?? 'NO') === 'SI');

        return [
            'permitido' => $abiertoGlobal,
            'motivo'    => $abiertoGlobal
                ? ''
                : "El periodo de captura para el {$periodo}° Trimestre se encuentra cerrado por Dirección Escolar.",
        ];
    }

    

public function index()
    {
        $db      = \Config\Database::connect();
        $session = session();

        $idDocente = (int) $session->get('id_docente');
        $grado     = $session->get('docente_grado');
        $grupo     = $session->get('docente_grupo');
        $periodo   = (int) ($this->request->getGet('periodo') ?? 1);

        if (!in_array($periodo, [1, 2, 3], true)) {
            $periodo = 1;
        }

        // Verificar permiso de captura para este periodo
        $estadoCaptura = $this->puedeCapturarPeriodo($idDocente, $periodo);

        // 1. Obtener alumnos activos del grupo del docente
        $alumnos = $db->table('alumnos_inscritos a')
            ->select([
                'a.id_alumno',
                'a.curp',
                'a.nombre_alumno',
                'a.primer_apellido_alumno',
                'a.segundo_apellido_alumno',
                'c.id_calif',
                "c.asig_{$periodo}01 AS c_101",
                "c.asig_{$periodo}02 AS c_102",
                "c.asig_{$periodo}03 AS c_103",
                "c.asig_{$periodo}04 AS c_104",
                "c.inasistencias_{$periodo} AS inasistencias"
            ])
            ->join('calificaciones c', 'c.id_alumno = a.id_alumno', 'left')
            ->where('a.grado', $grado)
            ->where('a.grupo', $grupo)
            ->groupStart()
                ->where('a.mov_f IS NULL')
                ->orWhere('a.mov_f !=', 'B')
            ->groupEnd()
            ->orderBy('a.primer_apellido_alumno', 'ASC')
            ->orderBy('a.segundo_apellido_alumno', 'ASC')
            ->orderBy('a.nombre_alumno', 'ASC')
            ->get()
            ->getResult();

        // 2. Garantizar que todo alumno inscrito tenga su registro base en la tabla calificaciones
        foreach ($alumnos as $al) {
            if (is_null($al->id_calif)) {
                $db->table('calificaciones')->insert(['id_alumno' => $al->id_alumno]);
                $al->c_101 = 5;
                $al->c_102 = 5;
                $al->c_103 = 5;
                $al->c_104 = 5;
                $al->inasistencias = '0';
            }
        }

        $data = [
            'titulo'          => 'Captura de Calificaciones',
            'grado'           => $grado,
            'grupo'           => $grupo,
            'periodo'         => $periodo,
            'alumnos'         => $alumnos,
            'capturaAbierta'  => $estadoCaptura['permitido'],
            'motivoBloqueo'   => $estadoCaptura['motivo'],
        ];

        return view('docentes/calificaciones/index', $data);
    }
   


     public function guardar()
    {
        $db      = \Config\Database::connect();
        $session = session();

        $idDocente = (int) $session->get('id_docente');
        $grado     = $session->get('docente_grado');
        $grupo     = $session->get('docente_grupo');
        $periodo   = (int) $this->request->getPost('periodo');
        $notas     = $this->request->getPost('notas');

        if (!in_array($periodo, [1, 2, 3], true) || empty($notas) || !is_array($notas)) {
            return redirect()->back()->with('error', 'Datos de evaluación inválidos.');
        }

        // Doble seguridad en servidor: impedir guardar si el periodo está cerrado
        $estadoCaptura = $this->puedeCapturarPeriodo($idDocente, $periodo);
        if (!$estadoCaptura['permitido']) {
            return redirect()->to(base_url("docentes/calificaciones?periodo={$periodo}"))
                             ->with('error', $estadoCaptura['motivo']);
        }

        // Obtener los IDs de alumnos válidos del grupo de este docente
        $alumnosValidos = $db->table('alumnos_inscritos')
            ->select('id_alumno')
            ->where('grado', $grado)
            ->where('grupo', $grupo)
            ->get()
            ->getResultArray();

        $idsPermitidos = array_column($alumnosValidos, 'id_alumno');
        $builderCalif  = $db->table('calificaciones');

        $db->transStart();

        foreach ($notas as $idAlumno => $campos) {
            $idAlumno = (int) $idAlumno;

            if (!in_array($idAlumno, $idsPermitidos)) {
                continue;
            }

            $c1      = max(5, min(10, (int) ($campos['c_101'] ?? 5)));
            $c2      = max(5, min(10, (int) ($campos['c_102'] ?? 5)));
            $c3      = max(5, min(10, (int) ($campos['c_103'] ?? 5)));
            $c4      = max(5, min(10, (int) ($campos['c_104'] ?? 5)));
            $inasist = max(0, min(99, (int) ($campos['inasistencias'] ?? 0)));

            $builderCalif->where('id_alumno', $idAlumno)->update([
                "asig_{$periodo}01"        => $c1,
                "asig_{$periodo}02"        => $c2,
                "asig_{$periodo}03"        => $c3,
                "asig_{$periodo}04"        => $c4,
                "inasistencias_{$periodo}" => (string) $inasist,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Ocurrió un error al guardar las calificaciones.');
        }

        return redirect()->to(base_url("docentes/calificaciones?periodo={$periodo}"))
                         ->with('success', "Calificaciones del {$periodo}° Periodo guardadas correctamente.");
    }
   


        public function concentrado()
    {
        $db      = \Config\Database::connect();
        $session = session();

        $grado = $session->get('docente_grado');
        $grupo = $session->get('docente_grupo');

        $escuela = $db->table('escuela')->select('nombre, cct, turno, ciclo_escolar')->get()->getRow();

        // Consultar alumnos activos del grupo con todas las columnas de los 3 periodos
        $alumnos = $db->table('alumnos_inscritos a')
            ->select([
                'a.id_alumno',
                'a.curp',
                'a.nombre_alumno',
                'a.primer_apellido_alumno',
                'a.segundo_apellido_alumno',
                'c.asig_101', 'c.asig_102', 'c.asig_103', 'c.asig_104', 'c.inasistencias_1',
                'c.asig_201', 'c.asig_202', 'c.asig_203', 'c.asig_204', 'c.inasistencias_2',
                'c.asig_301', 'c.asig_302', 'c.asig_303', 'c.asig_304', 'c.inasistencias_3',
            ])
            ->join('calificaciones c', 'c.id_alumno = a.id_alumno', 'left')
            ->where('a.grado', $grado)
            ->where('a.grupo', $grupo)
            ->groupStart()
                ->where('a.mov_f IS NULL')
                ->orWhere('a.mov_f !=', 'B')
            ->groupEnd()
            ->orderBy('a.primer_apellido_alumno', 'ASC')
            ->orderBy('a.segundo_apellido_alumno', 'ASC')
            ->orderBy('a.nombre_alumno', 'ASC')
            ->get()
            ->getResult();

        // Acumuladores para promedios generales del grupo
        $sumaGrupoAsig  = ['101' => 0, '102' => 0, '103' => 0, '104' => 0];
        $sumaGrupoFinal = 0;
        $totalInasistGrupo = 0;

        foreach ($alumnos as $al) {
            // Valores por defecto de 5 si aún no tuviera fila en calificaciones
            for ($p = 1; $p <= 3; $p++) {
                for ($m = 1; $m <= 4; $m++) {
                    $campo = "asig_{$p}0{$m}";
                    $al->$campo = (int) ($al->$campo ?? 5);
                }
                $campoIna = "inasistencias_{$p}";
                $al->$campoIna = (int) ($al->$campoIna ?? 0);
            }

            // Promedio anual por asignatura (a 1 decimal)
            $al->prom_101 = round(($al->asig_101 + $al->asig_201 + $al->asig_301) / 3, 1);
            $al->prom_102 = round(($al->asig_102 + $al->asig_202 + $al->asig_302) / 3, 1);
            $al->prom_103 = round(($al->asig_103 + $al->asig_203 + $al->asig_303) / 3, 1);
            $al->prom_104 = round(($al->asig_104 + $al->asig_204 + $al->asig_304) / 3, 1);

            // Promedio final general del alumno y total de inasistencias
            $al->prom_final        = round(($al->prom_101 + $al->prom_102 + $al->prom_103 + $al->prom_104) / 4, 1);
            $al->total_inasist     = $al->inasistencias_1 + $al->inasistencias_2 + $al->inasistencias_3;

            // Acumular para el pie de tabla
            $sumaGrupoAsig['101'] += $al->prom_101;
            $sumaGrupoAsig['102'] += $al->prom_102;
            $sumaGrupoAsig['103'] += $al->prom_103;
            $sumaGrupoAsig['104'] += $al->prom_104;
            $sumaGrupoFinal       += $al->prom_final;
            $totalInasistGrupo    += $al->total_inasist;
        }

        $totalAlumnos = count($alumnos);
        $promediosGrupo = [
            '101'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['101'] / $totalAlumnos, 1) : 0,
            '102'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['102'] / $totalAlumnos, 1) : 0,
            '103'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['103'] / $totalAlumnos, 1) : 0,
            '104'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['104'] / $totalAlumnos, 1) : 0,
            'final'   => $totalAlumnos > 0 ? round($sumaGrupoFinal / $totalAlumnos, 1) : 0,
            'inasist' => $totalInasistGrupo,
        ];

        $data = [
            'titulo'         => 'Concentrado Anual de Calificaciones',
            'escuela'        => $escuela,
            'grado'          => $grado,
            'grupo'          => $grupo,
            'alumnos'        => $alumnos,
            'promediosGrupo' => $promediosGrupo,
        ];

        return view('docentes/calificaciones/concentrado', $data);
    }

}

<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;

class CalificacionesController extends BaseController
{
   public function index()
{
    helper('grupos');

    $db       = \Config\Database::connect();
    $gradoRaw = trim((string) $this->request->getGet('grado'));
    $grupoRaw = trim((string) $this->request->getGet('grupo'));

    $grado = $gradoRaw !== '' ? $gradoRaw : null;
    $grupo = $grupoRaw !== '' ? normalizar_grupo($grupoRaw) : null;

    if ($grupo !== null && ! grupo_es_valido($grupo, null, true)) {
        $grupo = null;
    }

    $gruposDisponibles = letras_grupo_escuela();
    $gruposDisponibles[] = GRUPO_SIN_ASIGNAR;

    $escuela           = $db->table('escuela')->select('nombre, cct, turno, ciclo_escolar')->get()->getRow();
    $alumnos           = [];
    $docenteTitular    = null;
    $promediosGrupo    = [];
    $busquedaRealizada = ($grado !== null && $grupo !== null);

    if ($busquedaRealizada) {
        // 1. Buscar al docente activo asignado a ese grado y grupo
        $docenteBuilder = $db->table('docentes')
            ->select('nombre, salon')
            ->where('grado', $grado)
            ->where('activo', 'SI');

        if ($grupo === GRUPO_SIN_ASIGNAR) {
            $docenteBuilder->groupStart()
                ->where('LOWER(TRIM(grupo))', GRUPO_SIN_ASIGNAR)
                ->orWhere('grupo IS NULL')
                ->orWhere('TRIM(grupo)', '')
            ->groupEnd();
        } else {
            $docenteBuilder->where('UPPER(TRIM(grupo))', $grupo);
        }

        $docenteTitular = $docenteBuilder->get()->getRow();

        // 2. Consultar alumnos activos del grupo seleccionado con sus calificaciones de los 3 periodos
        $alumnosBuilder = $db->table('alumnos_inscritos a')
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
            ->where('a.grado', $grado);

        if ($grupo === GRUPO_SIN_ASIGNAR) {
            $alumnosBuilder->groupStart()
                ->where('LOWER(TRIM(a.grupo))', GRUPO_SIN_ASIGNAR)
                ->orWhere('a.grupo IS NULL')
                ->orWhere('TRIM(a.grupo)', '')
            ->groupEnd();
        } else {
            $alumnosBuilder->where('UPPER(TRIM(a.grupo))', $grupo);
        }

        $alumnos = $alumnosBuilder
            ->groupStart()
                ->where('a.mov_f IS NULL')
                ->orWhere('a.mov_f !=', 'B')
            ->groupEnd()
            ->orderBy('a.primer_apellido_alumno', 'ASC')
            ->orderBy('a.segundo_apellido_alumno', 'ASC')
            ->orderBy('a.nombre_alumno', 'ASC')
            ->get()
            ->getResult();

        // 3. Calcular promedios individuales y acumulados del grupo
        $sumaGrupoAsig     = ['101' => 0, '102' => 0, '103' => 0, '104' => 0];
        $sumaGrupoFinal    = 0;
        $totalInasistGrupo = 0;

        foreach ($alumnos as $al) {
            for ($p = 1; $p <= 3; $p++) {
                for ($m = 1; $m <= 4; $m++) {
                    $campo = "asig_{$p}0{$m}";
                    $al->$campo = (int) ($al->$campo ?? 5);
                }
                $campoIna = "inasistencias_{$p}";
                $al->$campoIna = (int) ($al->$campoIna ?? 0);
            }

            $al->prom_101      = round(($al->asig_101 + $al->asig_201 + $al->asig_301) / 3, 1);
            $al->prom_102      = round(($al->asig_102 + $al->asig_202 + $al->asig_302) / 3, 1);
            $al->prom_103      = round(($al->asig_103 + $al->asig_203 + $al->asig_303) / 3, 1);
            $al->prom_104      = round(($al->asig_104 + $al->asig_204 + $al->asig_304) / 3, 1);
            $al->prom_final    = round(($al->prom_101 + $al->prom_102 + $al->prom_103 + $al->prom_104) / 4, 1);
            $al->total_inasist = $al->inasistencias_1 + $al->inasistencias_2 + $al->inasistencias_3;

            $sumaGrupoAsig['101'] += $al->prom_101;
            $sumaGrupoAsig['102'] += $al->prom_102;
            $sumaGrupoAsig['103'] += $al->prom_103;
            $sumaGrupoAsig['104'] += $al->prom_104;
            $sumaGrupoFinal       += $al->prom_final;
            $totalInasistGrupo    += $al->total_inasist;
        }

        $totalAlumnos   = count($alumnos);
        $promediosGrupo = [
            '101'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['101'] / $totalAlumnos, 1) : 0,
            '102'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['102'] / $totalAlumnos, 1) : 0,
            '103'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['103'] / $totalAlumnos, 1) : 0,
            '104'     => $totalAlumnos > 0 ? round($sumaGrupoAsig['104'] / $totalAlumnos, 1) : 0,
            'final'   => $totalAlumnos > 0 ? round($sumaGrupoFinal / $totalAlumnos, 1) : 0,
            'inasist' => $totalInasistGrupo,
        ];
    }

    $data = [
        'titulo'            => 'Consulta de Calificaciones por Grupo',
        'escuela'           => $escuela,
        'grado'             => $grado,
        'grupo'             => $grupo,
        'gruposDisponibles' => $gruposDisponibles,
        'docenteTitular'    => $docenteTitular,
        'alumnos'           => $alumnos,
        'promediosGrupo'    => $promediosGrupo,
        'busquedaRealizada' => $busquedaRealizada,
    ];

    return view('direccion/calificaciones/index', $data);
}
    

        public function control()
    {
        $escuelaModel = new \App\Models\EscuelaModel();
        $docenteModel = new \App\Models\DocenteModel();

        $escuela = $escuelaModel->first();
        
        // Obtener docentes activos ordenados por grado y grupo
        $docentes = $docenteModel
            ->where('activo', 'SI')
            ->orderBy('grado', 'ASC')
            ->orderBy('grupo', 'ASC')
            ->orderBy('nombre', 'ASC')
            ->findAll();

        $data = [
            'titulo'   => 'Control de Periodos de Captura',
            'escuela'  => $escuela,
            'docentes' => $docentes,
        ];

        return view('direccion/calificaciones/control', $data);
    }



    public function guardarGlobal()
    {
        $escuelaModel = new \App\Models\EscuelaModel();
        $escuela      = $escuelaModel->first();

        if (!$escuela) {
            return redirect()->back()->with('error', 'No se encontró la configuración de la escuela.');
        }

        // Si el checkbox viene marcado es 'SI', de lo contrario 'NO'
        $p1 = $this->request->getPost('captura_p1') === 'SI' ? 'SI' : 'NO';
        $p2 = $this->request->getPost('captura_p2') === 'SI' ? 'SI' : 'NO';
        $p3 = $this->request->getPost('captura_p3') === 'SI' ? 'SI' : 'NO';

        $escuelaModel->update($escuela->id_escuela, [
            'captura_p1' => $p1,
            'captura_p2' => $p2,
            'captura_p3' => $p3,
        ]);

        return redirect()->to(base_url('direccion/calificaciones/control'))
                         ->with('success', 'El estado global de los periodos de captura se actualizó correctamente.');
    }



    public function guardarDocentes()
    {
        $permisos = $this->request->getPost('permisos'); // Arreglo [id_docente => 'GLOBAL'|'HABILITADO'|'BLOQUEADO']

        if (empty($permisos) || !is_array($permisos)) {
            return redirect()->back()->with('error', 'No se recibieron datos de docentes para actualizar.');
        }

        $docenteModel = new \App\Models\DocenteModel();
        $permitidos   = ['GLOBAL', 'HABILITADO', 'BLOQUEADO'];

        foreach ($permisos as $idDocente => $estado) {
            if (in_array($estado, $permitidos, true)) {
                $docenteModel->update((int) $idDocente, [
                    'permiso_captura' => $estado,
                ]);
            }
        }

        return redirect()->to(base_url('direccion/calificaciones/control'))
                         ->with('success', 'Los permisos individuales por docente se actualizaron correctamente.');
    }


    
        public function avance()
    {
        $db      = \Config\Database::connect();
        $periodo = (int) ($this->request->getGet('periodo') ?? 1);

        if (!in_array($periodo, [1, 2, 3], true)) {
            $periodo = 1;
        }

        // 1. Obtener estado global del periodo seleccionado en la escuela
        $escuela      = $db->table('escuela')->select('ciclo_escolar, captura_p1, captura_p2, captura_p3')->get()->getRow();
        $campoEstado  = "captura_p{$periodo}";
        $periodoAbierto = ($escuela && ($escuela->$campoEstado ?? 'NO') === 'SI');

        // 2. Obtener docentes activos indexados por "GRADO_GRUPO" para cruzar quién atiende cada salón
        $docentesRaw = $db->table('docentes')
            ->select('nombre, grado, grupo, permiso_captura')
            ->where('activo', 'SI')
            ->get()
            ->getResult();

        $mapaDocentes = [];
        foreach ($docentesRaw as $doc) {
            if (!empty($doc->grado) && !empty($doc->grupo)) {
                $mapaDocentes["{$doc->grado}_{$doc->grupo}"] = $doc;
            }
        }

        // 3. Consultar todos los alumnos activos y sus calificaciones del periodo elegido
        $alumnos = $db->table('alumnos_inscritos a')
            ->select([
                'a.grado',
                'a.grupo',
                "c.asig_{$periodo}01 AS c1",
                "c.asig_{$periodo}02 AS c2",
                "c.asig_{$periodo}03 AS c3",
                "c.asig_{$periodo}04 AS c4",
                "c.inasistencias_{$periodo} AS inasist",
            ])
            ->join('calificaciones c', 'c.id_alumno = a.id_alumno', 'left')
            ->groupStart()
                ->where('a.mov_f IS NULL')
                ->orWhere('a.mov_f !=', 'B')
            ->groupEnd()
            ->orderBy('a.grado', 'ASC')
            ->orderBy('a.grupo', 'ASC')
            ->get()
            ->getResult();

        // 4. Agrupar estadísticas por cada Grado y Grupo
        $gruposResumen = [];
        $totalAlumnosEscuela   = 0;
        $totalEvaluadosEscuela = 0;

        foreach ($alumnos as $al) {
            $llave = "{$al->grado}_{$al->grupo}";

            if (!isset($gruposResumen[$llave])) {
                $docInfo = $mapaDocentes[$llave] ?? null;
                $gruposResumen[$llave] = [
                    'grado'           => $al->grado,
                    'grupo'           => $al->grupo,
                    'docente'         => $docInfo->nombre ?? 'Sin docente asignado',
                    'permiso_docente' => $docInfo->permiso_captura ?? 'GLOBAL',
                    'total_alumnos'   => 0,
                    'evaluados'       => 0,
                    'pendientes'      => 0,
                    'porcentaje'      => 0,
                ];
            }

            $gruposResumen[$llave]['total_alumnos']++;
            $totalAlumnosEscuela++;

            // Se considera evaluado si tiene registro y alguna nota distinta del default (5) o inasistencias > 0
            $c1 = (int) ($al->c1 ?? 5);
            $c2 = (int) ($al->c2 ?? 5);
            $c3 = (int) ($al->c3 ?? 5);
            $c4 = (int) ($al->c4 ?? 5);
            $in = (int) ($al->inasist ?? 0);

            $tieneCaptura = ($c1 > 5 || $c2 > 5 || $c3 > 5 || $c4 > 5 || $in > 0);

            if ($tieneCaptura) {
                $gruposResumen[$llave]['evaluados']++;
                $totalEvaluadosEscuela++;
            } else {
                $gruposResumen[$llave]['pendientes']++;
            }
        }

        // 5. Calcular porcentajes finales y contadores de grupos
        $gruposCompletos  = 0;
        $gruposEnProceso  = 0;
        $gruposSinIniciar = 0;

        foreach ($gruposResumen as &$g) {
            $g['porcentaje'] = $g['total_alumnos'] > 0
                ? round(($g['evaluados'] / $g['total_alumnos']) * 100)
                : 0;

            if ($g['porcentaje'] === 100) {
                $gruposCompletos++;
            } elseif ($g['porcentaje'] > 0) {
                $gruposEnProceso++;
            } else {
                $gruposSinIniciar++;
            }
        }
        unset($g);

        $porcentajeGlobal = $totalAlumnosEscuela > 0
            ? round(($totalEvaluadosEscuela / $totalAlumnosEscuela) * 100)
            : 0;

        $data = [
            'titulo'                => 'Avance de Captura de Calificaciones',
            'periodo'               => $periodo,
            'periodoAbierto'        => $periodoAbierto,
            'cicloEscolar'          => $escuela->ciclo_escolar ?? '',
            'gruposResumen'         => $gruposResumen,
            'totalAlumnosEscuela'   => $totalAlumnosEscuela,
            'totalEvaluadosEscuela' => $totalEvaluadosEscuela,
            'porcentajeGlobal'      => $porcentajeGlobal,
            'gruposCompletos'       => $gruposCompletos,
            'gruposEnProceso'       => $gruposEnProceso,
            'gruposSinIniciar'      => $gruposSinIniciar,
        ];

        return view('direccion/calificaciones/avance', $data);
    }


}

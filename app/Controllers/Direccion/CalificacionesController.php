<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;

class CalificacionesController extends BaseController
{
    public function index()
    {
        $db    = \Config\Database::connect();
        $grado = $this->request->getGet('grado');
        $grupo = $this->request->getGet('grupo');

        $escuela           = $db->table('escuela')->select('nombre, cct, turno, ciclo_escolar')->get()->getRow();
        $alumnos           = [];
        $docenteTitular    = null;
        $promediosGrupo    = [];
        $busquedaRealizada = (!empty($grado) && !empty($grupo));

        if ($busquedaRealizada) {
            // 1. Buscar al docente activo asignado a ese grado y grupo
            $docenteTitular = $db->table('docentes')
                ->select('nombre, salon')
                ->where('grado', $grado)
                ->where('grupo', $grupo)
                ->where('activo', 'SI')
                ->get()
                ->getRow();

            // 2. Consultar alumnos activos del grupo seleccionado con sus calificaciones de los 3 periodos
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

            $totalAlumnos = count($alumnos);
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
            'docenteTitular'    => $docenteTitular,
            'alumnos'           => $alumnos,
            'promediosGrupo'    => $promediosGrupo,
            'busquedaRealizada' => $busquedaRealizada,
        ];

        return view('direccion/calificaciones/index', $data);
    }
}

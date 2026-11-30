<?php

namespace App\Controllers\Docentes;

use App\Controllers\BaseController;

class AlumnosController extends BaseController
{


       public function miGrupo()
    {
        $db      = \Config\Database::connect();
        $session = session();

        $grado = $session->get('docente_grado');
        $grupo = $session->get('docente_grupo');

        $escuela = $db->table('escuela')->select('nombre, ciclo_escolar, fecha_referencia')->get()->getRow();
        $fecha_comparacion = $escuela->fecha_referencia ?? date('Y-09-01');

        // 1. Consultar alumnos activos del grupo del docente (incluimos t.curp_tutor)
        $alumnos = $db->table('alumnos_inscritos a')
            ->select([
                'a.id_alumno',
                'a.curp',
                'a.nombre_alumno',
                'a.primer_apellido_alumno',
                'a.segundo_apellido_alumno',
                'a.sexo_alumno',
                'a.telefono_1',
                'a.telefono_emer',
                't.curp_tutor',
                't.nombre_tutor',
                't.primer_apellido_tutor',
                't.segundo_apellido_tutor',
                't.parentesco_tutor',
                'h.tipo_sangre',
                'h.alergia_medicamento',
                'h.alergia_alimento'
            ])
            ->join('tutores t', 't.id_alumno = a.id_alumno', 'left')
            ->join('historial_medico h', 'h.id_alumno = a.id_alumno', 'left')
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

        // 2. Obtener todos los alumnos activos con su tutor para cruzar hermanos en memoria (1 sola consulta)
        $todosActivos = $db->table('alumnos_inscritos a')
            ->select([
                'a.id_alumno',
                'a.nombre_alumno',
                'a.primer_apellido_alumno',
                'a.segundo_apellido_alumno',
                'a.grado',
                'a.grupo',
                't.curp_tutor',
                't.nombre_tutor',
                't.primer_apellido_tutor',
                't.segundo_apellido_tutor'
            ])
            ->join('tutores t', 't.id_alumno = a.id_alumno', 'inner')
            ->groupStart()
                ->where('a.mov_f IS NULL')
                ->orWhere('a.mov_f !=', 'B')
            ->groupEnd()
            ->orderBy('a.grado', 'ASC')
            ->orderBy('a.grupo', 'ASC')
            ->get()
            ->getResult();

        helper('funciones');

        $totalHombres = 0;
        $totalMujeres = 0;

        foreach ($alumnos as $al) {
            if ($al->sexo_alumno === 'HOMBRE') {
                $totalHombres++;
            } elseif ($al->sexo_alumno === 'MUJER') {
                $totalMujeres++;
            }

            // Calcular edad
            $datos_curp_alumno = datosCurp($al->curp);
            $fecha_nac_alumno  = $datos_curp_alumno['fecha_nacimiento'];
            $edad_alumno       = calculaEdad($fecha_nac_alumno, $fecha_comparacion);
            $al->edad          = $edad_alumno['anios'];

            // Buscar hermanos en toda la escuela comparando CURP o nombre completo del tutor principal
            $hermanos = [];
            $curpTutorActual   = strtoupper(trim($al->curp_tutor ?? ''));
            $nombreTutorActual = mb_strtoupper(trim("{$al->nombre_tutor} {$al->primer_apellido_tutor} {$al->segundo_apellido_tutor}"));

            if (!empty($curpTutorActual) || !empty($nombreTutorActual)) {
                foreach ($todosActivos as $otro) {
                    if ($otro->id_alumno == $al->id_alumno) {
                        continue; // Omitir al mismo alumno
                    }

                    $curpOtro   = strtoupper(trim($otro->curp_tutor ?? ''));
                    $nombreOtro = mb_strtoupper(trim("{$otro->nombre_tutor} {$otro->primer_apellido_tutor} {$otro->segundo_apellido_tutor}"));

                    $mismoTutor = (!empty($curpTutorActual) && $curpTutorActual === $curpOtro)
                               || (!empty($nombreTutorActual) && $nombreTutorActual === $nombreOtro);

                    if ($mismoTutor) {
                        $hermanos[] = [
                            'nombre' => trim("{$otro->nombre_alumno} {$otro->primer_apellido_alumno} {$otro->segundo_apellido_alumno}"),
                            'grado'  => $otro->grado,
                            'grupo'  => $otro->grupo,
                        ];
                    }
                }
            }

            $al->hermanos = $hermanos;
        }

        $data = [
            'titulo'       => 'Mi Grupo',
            'escuela'      => $escuela,
            'grado'        => $grado,
            'grupo'        => $grupo,
            'alumnos'      => $alumnos,
            'totalHombres' => $totalHombres,
            'totalMujeres' => $totalMujeres,
        ];

        return view('docentes/alumnos/mi_grupo', $data);
    }




        public function ver($idAlumno)
    {
        $db      = \Config\Database::connect();
        $session = session();

        $grado = $session->get('docente_grado');
        $grupo = $session->get('docente_grupo');

        // Consultar el expediente completo validando estrictamente que pertenezca a su grado y grupo
        $alumno = $db->table('alumnos_inscritos a')
            ->select('a.*, t.*, h.*, a.id_alumno AS id_alumno')
            ->join('tutores t', 't.id_alumno = a.id_alumno', 'left')
            ->join('historial_medico h', 'h.id_alumno = a.id_alumno', 'left')
            ->where('a.id_alumno', $idAlumno)
            ->where('a.grado', $grado)
            ->where('a.grupo', $grupo)
            ->get()
            ->getRow();

        if (!$alumno) {
            return redirect()->to(base_url('docentes/mi-grupo'))
                             ->with('error', 'El expediente solicitado no existe o no pertenece a tu grupo.');
        }

        $data = [
            'titulo' => 'Expediente del Alumno',
            'alumno' => $alumno,
        ];

        return view('docentes/alumnos/ver', $data);
    }


    

        public function generadorListas()
    {
        $db      = \Config\Database::connect();
        $session = session();

        $grado = $session->get('docente_grado');
        $grupo = $session->get('docente_grupo');

        $escuela = $db->table('escuela')->select('nombre, cct, turno, ciclo_escolar')->get()->getRow();

        // Consultar alumnos activos del grupo del docente con datos de contacto, domicilio y tutor
        $alumnos = $db->table('alumnos_inscritos a')
            ->select([
                'a.id_alumno',
                'a.curp',
                'a.nombre_alumno',
                'a.primer_apellido_alumno',
                'a.segundo_apellido_alumno',
                'a.telefono_1',
                'a.telefono_2',
                'a.telefono_emer',
                'a.calle_num_dom',
                'a.colonia_dom',
                'a.localidad_dom',
                'a.municipio_dom',
                'a.cp',
                't.nombre_tutor',
                't.primer_apellido_tutor',
                't.segundo_apellido_tutor',
                't.parentesco_tutor',
            ])
            ->join('tutores t', 't.id_alumno = a.id_alumno', 'left')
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

        $data = [
            'titulo'  => 'Generador de Listas de Grupo',
            'escuela' => $escuela,
            'grado'   => $grado,
            'grupo'   => $grupo,
            'alumnos' => $alumnos,
        ];

        return view('docentes/alumnos/listas', $data);
    }


}

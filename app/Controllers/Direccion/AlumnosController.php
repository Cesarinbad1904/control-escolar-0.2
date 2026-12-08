<?php

namespace App\Controllers\Direccion;
use App\Controllers\BaseController;


use App\Models\AlumnoModel;
use App\Models\TutorModel;
use App\Models\HistorialMedicoModel;
use App\Models\EscuelaModel;

class AlumnosController extends BaseController
{
    public function index()
    {
        $alumnoModel = new AlumnoModel();

        // Capturamos filtros desde la URL (GET)
        $busqueda = trim((string) $this->request->getGet('q'));
        $grado    = $this->request->getGet('grado');
        $grupo    = $this->request->getGet('grupo');
        $estatus  = $this->request->getGet('estatus'); // 'activos', 'bajas', 'todos'

        // Construimos la consulta dinámicamente
        if ($busqueda !== '') {
            $alumnoModel->groupStart()
                ->like('curp', $busqueda)
                ->orLike('nombre_alumno', $busqueda)
                ->orLike('primer_apellido_alumno', $busqueda)
                ->orLike('segundo_apellido_alumno', $busqueda)
                ->orLike("CONCAT(nombre_alumno, ' ', primer_apellido_alumno, ' ', segundo_apellido_alumno)", $busqueda)
            ->groupEnd();
        }

        if (!empty($grado)) {
            $alumnoModel->where('grado', $grado);
        }

        if (!empty($grupo)) {
            $alumnoModel->where('grupo', $grupo);
        }

        if ($estatus === 'bajas') {
            $alumnoModel->where('mov_f', 'B');
        } elseif ($estatus === 'activos' || empty($estatus)) {
            // Por defecto mostramos los activos, o puedes cambiarlo a 'todos' si prefieres
            if ($estatus === 'activos') {
                $alumnoModel->groupStart()
                    ->where('mov_f !=', 'B')
                    ->orWhere('mov_f', null)
                ->groupEnd();
            }
        }

        // Obtenemos grupos distintos disponibles para llenar el select dinámicamente
        $db = \Config\Database::connect();
        $gruposDisponibles = $db->table('alumnos_inscritos')
            ->select('grupo')
            ->distinct()
            ->orderBy('grupo', 'ASC')
            ->get()
            ->getResult();

        $data = [
            'titulo'            => 'Directorio de Alumnos Inscritos',
            'alumnos'           => $alumnoModel->orderBy('grado', 'ASC')
                                               ->orderBy('grupo', 'ASC')
                                               ->orderBy('primer_apellido_alumno', 'ASC')
                                               ->paginate(15),
            'pager'             => $alumnoModel->pager,
            'gruposDisponibles' => $gruposDisponibles,
            'filtros'           => [
                'q'       => $busqueda,
                'grado'   => $grado,
                'grupo'   => $grupo,
                'estatus' => $estatus,
            ],
        ];

        return view('direccion/alumnos/index', $data);
    }

    

        public function registrarMovimiento()
    {
        $rules = [
            'id_alumno'        => 'required|is_natural_no_zero',
            'tipo_movimiento'  => 'required|in_list[A,B,REACTIVAR]',
            'fecha_movimiento' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Por favor verifica los datos del movimiento y la fecha.');
        }

        $alumnoModel = new AlumnoModel();
        $idAlumno    = $this->request->getPost('id_alumno');
        $tipo        = $this->request->getPost('tipo_movimiento');
        $fecha       = $this->request->getPost('fecha_movimiento');

        $alumno = $alumnoModel->find($idAlumno);
        if (!$alumno) {
            return redirect()->back()->with('error', 'El alumno seleccionado no existe.');
        }

        $datosActualizar = [];
        $movFinalTutor   = null; // Valor de mov_f que se reflejará en la tabla tutores

        if ($tipo === 'A') {
            // Movimiento de ALTA
            $datosActualizar = [
                'mov_i'      => 'A',
                'fecha_alta' => $fecha,
                'mov_f'      => null, // Si estaba dado de baja, vuelve a estar activo
                'fecha_baja' => null,
            ];
            $movFinalTutor = null;
            $mensaje       = 'Movimiento de ALTA registrado correctamente.';
        } elseif ($tipo === 'B') {
            // Movimiento de BAJA
            $datosActualizar = [
                'mov_f'      => 'B', // Nota: cámbialo a 1 si tu columna mov_f es numérica
                'fecha_baja' => $fecha,
            ];
            $movFinalTutor = 'B'; // Mismo valor en tutores para que coincidan las estadísticas
            $mensaje       = 'Movimiento de BAJA registrado correctamente.';
        } elseif ($tipo === 'REACTIVAR') {
            // Quitar baja y volver a Inscripción normal
            $datosActualizar = [
                'mov_i'      => 'I',
                'mov_f'      => null,
                'fecha_baja' => null,
            ];
            $movFinalTutor = null;
            $mensaje       = 'El alumno ha sido reactivado como Inscripción vigente.';
        }

        // Iniciamos transacción para garantizar que ambas tablas se actualicen juntas
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Actualizar movimiento en alumnos_inscritos
        // (Asegúrate de tener mov_i, mov_f, fecha_alta, fecha_baja en $allowedFields de AlumnoModel)
        $alumnoModel->update($idAlumno, $datosActualizar);

        // 2. Sincronizar el campo mov_f en la tabla tutores usando la llave foránea id_alumno
        $db->table('tutores')
            ->where('id_alumno', $idAlumno)
            ->update(['mov_f' => $movFinalTutor]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Ocurrió un error al registrar el movimiento en el expediente y tutores.');
        }

        return redirect()->to(site_url('direccion/alumnos'))->with('success', $mensaje);
    }




       public function actualizarGradoGrupo()
{
    helper('grupos');

    $rules = [
        'id_alumno' => 'required|is_natural_no_zero',
        'grado'     => 'required|in_list[1,2,3,4,5,6]',
        'grupo'     => 'required|max_length[15]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()->withInput()->with('error', 'Por favor selecciona un grado y un grupo válido.');
    }

    $alumnoModel = new AlumnoModel();
    $idAlumno    = (int) $this->request->getPost('id_alumno');
    $grado       = trim((string) $this->request->getPost('grado'));
    $grupo       = normalizar_grupo($this->request->getPost('grupo'));

    if (! grupo_es_valido($grupo)) {
        return redirect()->back()->withInput()->with('error', 'El grupo seleccionado no está permitido para esta escuela.');
    }

    if (! $alumnoModel->find($idAlumno)) {
        return redirect()->back()->with('error', 'El alumno seleccionado no existe.');
    }

    // Asegúrate de tener 'grado' y 'grupo' en $allowedFields de AlumnoModel
    $alumnoModel->update($idAlumno, [
        'grado' => $grado,
        'grupo' => $grupo,
    ]);

    $textoGrupo = ($grupo === GRUPO_SIN_ASIGNAR) ? 'Sin asignar' : $grupo;

    return redirect()->back()->with(
        'success',
        "Grado y grupo actualizados correctamente a {$grado}° {$textoGrupo}."
    );
}





// ======= Método eliminar alumno ================
        public function eliminar()
    {
        $rules = [
            'id_alumno' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Solicitud de eliminación no válida.');
        }

        $alumnoModel = new AlumnoModel();
        $idAlumno    = $this->request->getPost('id_alumno');

        $alumno = $alumnoModel->find($idAlumno);
        if (!$alumno) {
            return redirect()->back()->with('error', 'El alumno que intentas eliminar no existe.');
        }

        $nombreCompleto = "{$alumno->nombre_alumno} {$alumno->primer_apellido_alumno} {$alumno->segundo_apellido_alumno}";

        // Si en AlumnoModel tienes $useSoftDeletes = true, usa delete($idAlumno, true) para borrado definitivo
        $alumnoModel->delete($idAlumno, true);

        return redirect()->back()->with('success', "El expediente de {$nombreCompleto} ha sido eliminado definitivamente.");
    }




    // === Método ver el expediente completo ======
   public function ver($idAlumno = null)
{
    $alumnoModel    = new AlumnoModel();
    $tutorModel     = new TutorModel();
    $historialModel = new HistorialMedicoModel();

    $alumno = $alumnoModel->find($idAlumno);
    if (!$alumno) {
        return redirect()->to(site_url('direccion/alumnos'))
                         ->with('error', 'El expediente solicitado no existe.');
    }

    $tutor     = $tutorModel->where('id_alumno', $idAlumno)->first();
    $historial = $historialModel->where('id_alumno', $idAlumno)->first();

    // Buscar otros alumnos activos con el mismo tutor principal (CURP)
    $hermanos = [];
    if ($tutor && !empty($tutor->curp_tutor)) {
        $db = \Config\Database::connect();
        $hermanos = $db->table('tutores')
            ->select('
                alumnos_inscritos.id_alumno,
                alumnos_inscritos.nombre_alumno,
                alumnos_inscritos.primer_apellido_alumno,
                alumnos_inscritos.segundo_apellido_alumno,
                alumnos_inscritos.grado,
                alumnos_inscritos.grupo,
                alumnos_inscritos.mov_f
            ')
            ->join('alumnos_inscritos', 'alumnos_inscritos.id_alumno = tutores.id_alumno')
            ->where('tutores.curp_tutor', $tutor->curp_tutor)
            ->where('alumnos_inscritos.id_alumno !=', (int) $idAlumno)
            ->groupStart()
                ->where('alumnos_inscritos.mov_f !=', 'B')
                ->orWhere('alumnos_inscritos.mov_f', null)
            ->groupEnd()
            ->orderBy('alumnos_inscritos.grado', 'ASC')
            ->orderBy('alumnos_inscritos.grupo', 'ASC')
            ->orderBy('alumnos_inscritos.primer_apellido_alumno', 'ASC')
            ->get()
            ->getResult();
    }

    $data = [
        'titulo'    => 'Expediente Escolar del Alumno',
        'alumno'    => $alumno,
        'tutor'     => $tutor,
        'historial' => $historial,
        'hermanos'  => $hermanos,
    ];

    return view('direccion/alumnos/ver', $data);
}




// === Método consulta alumnos por grupo ===================
   public function porGrupo()
{
    helper('grupos');

    $alumnoModel  = new AlumnoModel();
    $escuelaModel = new EscuelaModel();

    // Buscar los datos de la escuela
    $escuela = $escuelaModel->where('id_escuela', 1)->first();

    // Si la tabla escuela tiene una columna con el tope de letra, puedes pasarla aquí;
    // mientras tanto usa la constante GRUPO_LETRA_MAXIMA_ESCUELA (ej. 'F').
    $maxLetraEscuela = $escuela->letra_max_grupo ?? null;

    $db = \Config\Database::connect();

    $gradosDisponibles = $db->table('alumnos_inscritos')
        ->select('grado')
        ->distinct()
        ->where('grado IS NOT NULL')
        ->where('grado !=', '')
        ->orderBy('grado', 'ASC')
        ->get()
        ->getResult();

    // Letras permitidas según la escuela (A..tope) + 'sin asignar'
    $gruposDisponibles = letras_grupo_escuela($maxLetraEscuela);
    $gruposDisponibles[] = GRUPO_SIN_ASIGNAR;

    $gradoSeleccionadoRaw = trim((string) $this->request->getGet('grado'));
    $grupoSeleccionadoRaw = trim((string) $this->request->getGet('grupo'));

    $gradoSeleccionado = $gradoSeleccionadoRaw !== '' ? $gradoSeleccionadoRaw : null;
    $grupoSeleccionado = $grupoSeleccionadoRaw !== '' ? normalizar_grupo($grupoSeleccionadoRaw) : null;

    // Validar que el grupo pertenezca a las opciones disponibles (A..tope o 'sin asignar')
    if ($grupoSeleccionado !== null && ! grupo_es_valido($grupoSeleccionado, $maxLetraEscuela, true)) {
        $grupoSeleccionado = null;
    }

    $alumnos = [];
    $resumen = ['total' => 0, 'hombres' => 0, 'mujeres' => 0];

    if (! empty($gradoSeleccionado) && ! empty($grupoSeleccionado)) {
        // 1. Traemos a los alumnos del grupo junto con la CURP de su tutor principal
        $queryAlumnos = $alumnoModel
            ->select('alumnos_inscritos.*, tutores.curp_tutor, tutores.nombre_tutor, tutores.primer_apellido_tutor')
            ->join('tutores', 'tutores.id_alumno = alumnos_inscritos.id_alumno', 'left')
            ->where('alumnos_inscritos.grado', $gradoSeleccionado);

        if ($grupoSeleccionado === GRUPO_SIN_ASIGNAR) {
            $queryAlumnos->groupStart()
                ->where('LOWER(TRIM(alumnos_inscritos.grupo))', GRUPO_SIN_ASIGNAR)
                ->orWhere('alumnos_inscritos.grupo IS NULL')
                ->orWhere('TRIM(alumnos_inscritos.grupo)', '')
            ->groupEnd();
        } else {
            $queryAlumnos->where('UPPER(TRIM(alumnos_inscritos.grupo))', $grupoSeleccionado);
        }

        $alumnos = $queryAlumnos
            ->groupStart()
                ->where('alumnos_inscritos.mov_f !=', 'B') // No se seleccionan las bajas
                ->orWhere('alumnos_inscritos.mov_f', null)
            ->groupEnd()
            ->orderBy('alumnos_inscritos.primer_apellido_alumno', 'ASC')
            ->orderBy('alumnos_inscritos.segundo_apellido_alumno', 'ASC')
            ->orderBy('alumnos_inscritos.nombre_alumno', 'ASC')
            ->findAll();

        // 2. Recopilamos todas las CURP de tutores de este salón (sin duplicados ni vacíos)
        $curpsTutores = [];
        foreach ($alumnos as $al) {
            $al->grupo = normalizar_grupo($al->grupo);
            $resumen['total']++;
            if ($al->sexo_alumno === 'HOMBRE') {
                $resumen['hombres']++;
            } elseif ($al->sexo_alumno === 'MUJER') {
                $resumen['mujeres']++;
            }

            if (! empty($al->curp_tutor)) {
                $curpsTutores[] = $al->curp_tutor;
            }
        }
        $curpsTutores = array_unique($curpsTutores);

        // 3. Buscamos en toda la escuela qué alumnos activos comparten alguna de esas CURP de tutor
        $hermanosPorTutor = [];
        if (! empty($curpsTutores)) {
            $coincidencias = $db->table('tutores')
                ->select('tutores.curp_tutor, alumnos_inscritos.id_alumno, alumnos_inscritos.nombre_alumno, alumnos_inscritos.primer_apellido_alumno, alumnos_inscritos.segundo_apellido_alumno, alumnos_inscritos.grado, alumnos_inscritos.grupo')
                ->join('alumnos_inscritos', 'alumnos_inscritos.id_alumno = tutores.id_alumno')
                ->whereIn('tutores.curp_tutor', $curpsTutores)
                ->groupStart()
                    ->where('alumnos_inscritos.mov_f !=', 'B')
                    ->orWhere('alumnos_inscritos.mov_f', null)
                ->groupEnd()
                ->orderBy('alumnos_inscritos.grado', 'ASC')
                ->orderBy('alumnos_inscritos.grupo', 'ASC')
                ->get()
                ->getResult();

            foreach ($coincidencias as $item) {
                $hermanosPorTutor[$item->curp_tutor][] = $item;
            }
        }

        // 4. Asignamos a cada alumno su arreglo de hermanos (excluyéndose a sí mismo)
        foreach ($alumnos as $al) {
            $al->hermanos = [];
            if (! empty($al->curp_tutor) && isset($hermanosPorTutor[$al->curp_tutor])) {
                foreach ($hermanosPorTutor[$al->curp_tutor] as $posibleHermano) {
                    if ((int) $posibleHermano->id_alumno !== (int) $al->id_alumno) {
                        $grupoHermano = normalizar_grupo($posibleHermano->grupo);
                        $al->hermanos[] = [
                            'nombre' => "{$posibleHermano->nombre_alumno} {$posibleHermano->primer_apellido_alumno} {$posibleHermano->segundo_apellido_alumno}",
                            'grado'  => $posibleHermano->grado,
                            'grupo'  => $grupoHermano === GRUPO_SIN_ASIGNAR ? 'Sin asignar' : $grupoHermano,
                        ];
                    }
                }
            }
        }
    }

    $data = [
        'titulo'            => 'Consulta de Alumnos por Grupo',
        'gradosDisponibles' => $gradosDisponibles,
        'gruposDisponibles' => $gruposDisponibles,
        'gradoSeleccionado' => $gradoSeleccionado,
        'grupoSeleccionado' => $grupoSeleccionado,
        'alumnos'           => $alumnos,
        'resumen'           => $resumen,
        'escuela'           => $escuela,
    ];

    return view('direccion/alumnos/por_grupo', $data);
}



    public function estadisticaEdades()
    {
        $db = \Config\Database::connect();
        $gradoSeleccionado = $this->request->getGet('grado') ?? 'todos'; // Por defecto muestra de 1° a 6°

        // 1. Obtener fecha_referencia de la tabla escuela
        $escuela = $db->table('escuela')->select('fecha_referencia, ciclo_escolar')->get()->getRow();
        $fechaReferencia = $escuela->fecha_referencia ?? date('Y-09-01');

        // 2. Consultar alumnos elegibles (solo mov_i = 'I' y sin baja mov_f != 'B')
        $builder = $db->table('alumnos_inscritos')
            ->select('grado, fec_nac_alumno, sexo_alumno, reprobado')
            ->where('mov_i', 'I')
            ->groupStart()
                ->where('mov_f IS NULL')
                ->orWhere('mov_f !=', 'B')
            ->groupEnd();

        if ($gradoSeleccionado !== 'todos') {
            $builder->where('grado', $gradoSeleccionado);
        }

        $alumnos = $builder->get()->getResult();

        // 3. Definir estructura base de columnas y filas
        $columnasEdad = ['menor_6', 6, 7, 8, 9, 10, 11, 12, 13, 14, '15_mas'];
        $plantillaFila = array_fill_keys($columnasEdad, 0);
        $plantillaFila['total'] = 0;

        $plantillaBloque = [
            'filas' => [
                'HOMBRE_NO' => $plantillaFila, // Hom - Nuevo Ingreso
                'HOMBRE_SI' => $plantillaFila, // Hom - Repetidores
                'MUJER_NO'  => $plantillaFila, // Muj - Nuevo Ingreso
                'MUJER_SI'  => $plantillaFila, // Muj - Repetidores
            ],
            'subtotal' => $plantillaFila,
        ];

        $gradosAMostrar = ($gradoSeleccionado === 'todos') ? ['1', '2', '3', '4', '5', '6'] : [$gradoSeleccionado];
        $datosPorGrado = [];
        foreach ($gradosAMostrar as $g) {
            $datosPorGrado[$g] = $plantillaBloque;
        }

        // Bloque de Totales Generales (igual a la imagen adjunta)
        $totalesGenerales = $plantillaBloque;

        $refDate = new \DateTime($fechaReferencia);

        // 4. Calcular edad exacta y acumular en su grado y en el total general
        foreach ($alumnos as $al) {
            if (empty($al->fec_nac_alumno) || !isset($datosPorGrado[$al->grado])) {
                continue;
            }

            $nacDate = new \DateTime($al->fec_nac_alumno);
            $edad = (int) $nacDate->diff($refDate)->y;

            if ($edad < 6) {
                $claveEdad = 'menor_6';
            } elseif ($edad >= 15) {
                $claveEdad = '15_mas';
            } else {
                $claveEdad = $edad;
            }

            $sexo      = strtoupper($al->sexo_alumno);
            $rep       = strtoupper($al->reprobado ?? 'NO');
            $llaveFila = "{$sexo}_{$rep}";
            $g         = (string) $al->grado;

            if (isset($datosPorGrado[$g]['filas'][$llaveFila])) {
                // Acumular en el grado correspondiente
                $datosPorGrado[$g]['filas'][$llaveFila][$claveEdad]++;
                $datosPorGrado[$g]['filas'][$llaveFila]['total']++;
                $datosPorGrado[$g]['subtotal'][$claveEdad]++;
                $datosPorGrado[$g]['subtotal']['total']++;

                // Acumular en el bloque de Totales Generales
                $totalesGenerales['filas'][$llaveFila][$claveEdad]++;
                $totalesGenerales['filas'][$llaveFila]['total']++;
                $totalesGenerales['subtotal'][$claveEdad]++;
                $totalesGenerales['subtotal']['total']++;
            }
        }

        $data = [
            'titulo'            => 'Estadística por Grado, Sexo y Edad',
            'gradoSeleccionado' => $gradoSeleccionado,
            'fechaReferencia'   => $fechaReferencia,
            'cicloEscolar'      => $escuela->ciclo_escolar ?? '',
            'columnasEdad'      => $columnasEdad,
            'datosPorGrado'     => $datosPorGrado,
            'totalesGenerales'  => $totalesGenerales,
        ];

        return view('direccion/alumnos/estadistica_edades', $data);
    }



// =========== Método para mostrar la página de edición de un alumno existente 

public function edit($id = null) {

    // Recibir el id_alumno enviado por POST
    //$id = $this->request->getPost('id_alumno');

    // 1. Obtener id desde GET (parámetro de URL) o desde POST (formulario)
    $id = $id ?? $this->request->getPost('id_alumno');
    $id = strtoupper(trim((string) $id));

    if (!$id) {
        return redirect()->to('/alumno')->with('error', 'ID no proporcionado');
    }

// Instanciar los tres modelos necesarios
        $alumnoModel  = new AlumnoModel();
        $tutorModel   = new TutorModel();
        $medicoModel  = new HistorialMedicoModel();

// Buscar los datos del alumno
    $alumno = $alumnoModel->find($id);
    
// Validar si el alumno existe antes de continuar
    if (!$alumno) {
        return redirect()->to('/alumno')->with('error', 'Alumno no encontrado');
    }


// Preparar el arreglo de datos para la vista    
    $data = [
        'alumno' => $alumno,
        'tutor'  => $tutorModel->where('id_alumno', $id)->first(),
        'medico' => $medicoModel->where('id_alumno', $id)->first()
    ];

// enviar todo el arreglo a la vista
return view('direccion/alumnos/edit', $data);
   
}
// =========================================================================    





// =========== Método para actualizar un alumno =======================

public function update($id_alumno = null) {
 
helper('funciones');

    if (!$id_alumno) {
        return redirect()->to('/alumno')->with('error', 'ID no válido');
    }

// Instanciar los tres modelos necesarios
        $alumnoModel  = new AlumnoModel();
        $tutorModel   = new TutorModel();
        $medicoModel  = new HistorialMedicoModel();


// Verificar que el alumno realmente exista
    if (!$alumnoModel->find($id_alumno)) {
        return redirect()->to('/alumno')->with('error', 'Alumno no encontrado.');
    }


   // Ejecuta la validación llamando al grupo centralizado
    if (! $this->validate('registroAlumno')) {
        // Si falla, regresa con los errores personalizados en español
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    } else {

   
// Preparar e Insertar los datos del Alumno (Tabla Padre)
        $curp_alumno = $this->request->getPost('curp_alumno');
        $datos_curp_alumno = datosCurp($curp_alumno);

        $datosAlumno = [
            'curp'    => $this->request->getPost('curp_alumno'),
            'nombre_alumno'    => $this->request->getPost('nombre_alumno'),
            'primer_apellido_alumno'    => $this->request->getPost('primer_apellido_alumno'),
            'segundo_apellido_alumno'    => $this->request->getPost('segundo_apellido_alumno'),
            'sexo_alumno'             => $datos_curp_alumno['sexo'],
            'fec_nac_alumno'            => $datos_curp_alumno['fecha_nacimiento'],
            'entidad_nac_alumno'            => $datos_curp_alumno['entidad_nac'],
            'nacionalidad_alumno'            => $this->request->getPost('nacionalidad_alumno'),
            'entidad_dom'            => $this->request->getPost('entidad_dom'),
            'municipio_dom'            => $this->request->getPost('municipio_dom'),
            'localidad_dom'            => $this->request->getPost('localidad_dom'),
            'colonia_dom'            => $this->request->getPost('colonia_dom'),
            'calle_num_dom'            => $this->request->getPost('calle_num_dom'),
            'entre_calle_1'            => $this->request->getPost('entre_calle_1'),
            'entre_calle_2'            => $this->request->getPost('entre_calle_2'),
            'cp'                        => $this->request->getPost('cp'),
            'referencia_dom'            => $this->request->getPost('referencia_dom'),
            'telefono_1'            => $this->request->getPost('telefono_1'),
            'telefono_2'            => $this->request->getPost('telefono_2'),
            'telefono_emer'            => $this->request->getPost('telefono_emer'),
            'email_alumno'            => strtolower(trim($this->request->getPost('email_alumno'))),
            'rs_alumno'            => $this->request->getPost('rs_alumno'),
            'rs_user_alumno'            => $this->request->getPost('rs_user_alumno'),
            'num_personas'            => $this->request->getPost('num_personas'),
            'vive_con'            => $this->request->getPost('vive_con'),
            'sosten_econ'            => $this->request->getPost('sosten_econ'),
            'nombre_escuela_procedencia'            => $this->request->getPost('nombre_escuela_procedencia'),
            'computadora'            => $this->request->getPost('computadora'),
            'tablet'            => $this->request->getPost('tablet'),
            'internet_casa'            => $this->request->getPost('internet_casa'),
            'internet_movil'            => $this->request->getPost('internet_movil'),
            'tv_paga'            => $this->request->getPost('tv_paga'),
            'tv_abierta'            => $this->request->getPost('tv_abierta'),
            'radio'            => $this->request->getPost('radio'),
            'grado'            => $this->request->getPost('grado'),
            'grupo'            => $this->request->getPost('grupo'),
            'mov_i'            => $this->request->getPost('mov_i'),
            'reprobado'            => $this->request->getPost('reprobado'),
            'origen'            => $this->request->getPost('origen'),
            'anios_prescolar'   => $this->request->getPost('anios_prescolar')

            ];
       
        
        
   // Preparar e Insertar los datos del Tutor (Tabla Hija 1)
    
        $curp_tutor = $this->request->getPost('curp_tutor');
        $datos_curp_tutor = datosCurp($curp_tutor);

        $curp_tutor2 = $this->request->getPost('curp_tutor2');
        $datos_curp_tutor2 = datosCurp($curp_tutor2);

        $datosTutor = [
            'curp_tutor'     => $this->request->getPost('curp_tutor'),
            'nombre_tutor' => $this->request->getPost('nombre_tutor'),
            'primer_apellido_tutor' => $this->request->getPost('primer_apellido_tutor'),
            'segundo_apellido_tutor' => $this->request->getPost('segundo_apellido_tutor'),
            'sexo_tutor'     => $datos_curp_tutor['sexo'],
            'fec_nac_tutor'     => $datos_curp_tutor['fecha_nacimiento'],
            'entidad_nac_tutor'     => $datos_curp_tutor['entidad_nac'],
            'nacionalidad_tutor' => $this->request->getPost('nacionalidad_tutor'),
            'ocupacion_tutor' => $this->request->getPost('ocupacion_tutor'),
            'estudios_tutor' => $this->request->getPost('estudios_tutor'),
            'parentesco_tutor' => $this->request->getPost('parentesco_tutor'),
            'salario_tutor' => $this->request->getPost('salario_tutor'),
            'estudios_tutor' => $this->request->getPost('estudios_tutor'),
            'estado_civil_tutor' => $this->request->getPost('estado_civil_tutor'),
            'email_tutor' => strtolower(trim($this->request->getPost('email_tutor'))),
            'rs_tutor' => $this->request->getPost('rs_tutor'),
            'rs_user_tutor' => $this->request->getPost('rs_user_tutor'),
            'curp_tutor2'     => $this->request->getPost('curp_tutor2'),
            'nombre_tutor2' => $this->request->getPost('nombre_tutor2'),
            'primer_apellido_tutor2' => $this->request->getPost('primer_apellido_tutor2'),
            'segundo_apellido_tutor2' => $this->request->getPost('segundo_apellido_tutor2'),
            'sexo_tutor2'     => $datos_curp_tutor2['sexo'],
            'ocupacion_tutor2' => $this->request->getPost('ocupacion_tutor2'),
            'estudios_tutor2' => $this->request->getPost('estudios_tutor2'),
            'parentesco_tutor2' => $this->request->getPost('parentesco_tutor2'),
            'salario_tutor2' => $this->request->getPost('salario_tutor2'),
            'estado_civil_tutor2' => $this->request->getPost('estado_civil_tutor2'),
            'email_tutor2' => strtolower(trim($this->request->getPost('email_tutor2'))),
            'rs_tutor2' => $this->request->getPost('rs_tutor2'),
            'rs_user_tutor2' => $this->request->getPost('rs_user_tutor2'),
            'responsabilidad' => $this->request->getPost('responsabilidad'),
            'recoge' => $this->request->getPost('recoge')            

        ];
        

        // Preparar e Insertar el Historial Médico (Tabla Hija 2)
       
        $datosMedico = [
            'estatura'    => $this->request->getPost('estatura'),
            'peso'       => $this->request->getPost('peso'),
            'tipo_sangre'       => $this->request->getPost('tipo_sangre'),
            'talla_zapato'       => $this->request->getPost('talla_zapato'),
            'zapato_orto'       => $this->request->getPost('zapato_orto'),
            'lentes'       => $this->request->getPost('lentes'),
            'vacunas'       => $this->request->getPost('vacunas'),
            'apoyo_1' => $this->request->getPost('apoyo_1'),
            'apoyo_2' => $this->request->getPost('apoyo_2'),
            'apoyo_3' => $this->request->getPost('apoyo_3'),
            'apoyo_4' => $this->request->getPost('apoyo_4'),
            'apoyo_5' => $this->request->getPost('apoyo_5'),
            'otro_apoyo'       => $this->request->getPost('otro_apoyo'),
            'discapacidad'       => $this->request->getPost('discapacidad'),
            'covid'       => $this->request->getPost('covid'),
            'covid_dosis'       => $this->request->getPost('covid_dosis'),
            'ultimas_enfermedades'       => $this->request->getPost('ultimas_enfermedades'),
            'enfermedades_frecuentes'       => $this->request->getPost('enfermedades_frecuentes'),
            'nombre_medico'       => $this->request->getPost('nombre_medico'),
            'tel_medico'       => $this->request->getPost('tel_medico'),
            'institucion_dh'       => $this->request->getPost('institucion_dh'),
            'recomendaciones'       => $this->request->getPost('recomendaciones'),
            'sobrepeso' => $this->request->getPost('sobrepeso'), 
            'corazon' => $this->request->getPost('corazon'),   
            'bronquitis' => $this->request->getPost('bronquitis'),
            'hemorragias' => $this->request->getPost('hemorragias'),  
            'epilepsia' => $this->request->getPost('epilepsia'),  
            'fiebre_reumatica' => $this->request->getPost('fiebre_reumatica'),  
            'cancer' => $this->request->getPost('cancer'), 
            'diabetes' => $this->request->getPost('diabetes'),
            'amigdalitis' => $this->request->getPost('amigdalitis'),  
            'anemia' => $this->request->getPost('anemia'), 
            'hepatitis' => $this->request->getPost('hepatitis'),
            'neoplasias' => $this->request->getPost('neoplasias'),

            'enfermedad_cronica'       => $this->request->getPost('enfermedad_cronica'),

            'dificultad_dormir' => $this->request->getPost('dificultad_dormir'),
            'fiebre_frecuente' => $this->request->getPost('fiebre_frecuente'), 
            'falta_aire' => $this->request->getPost('falta_aire'),
            'dolor_piernas' => $this->request->getPost('dolor_piernas'),
            'desmayos_frecuentes' => $this->request->getPost('desmayos_frecuentes'),
            'transfusion' => $this->request->getPost('transfusion'),
            'impedimento' => $this->request->getPost('impedimento'),

            'alergia_medicamento'       => $this->request->getPost('alergia_medicamento'),
            'alergia_alimento'       => $this->request->getPost('alergia_alimento'),
            'hemorragias_frecuentes'       => $this->request->getPost('hemorragias_frecuentes'),
            'antecedente_medico'       => $this->request->getPost('antecedente_medico'),
            'intervencion_quirurgica'       => $this->request->getPost('intervencion_quirurgica'),
            'familiar_diabetes'       => $this->request->getPost('familiar_diabetes'),
            'familiar_corazon'       => $this->request->getPost('familiar_corazon'),
            'familiar_hipertension'       => $this->request->getPost('familiar_hipertension'),
            'familiar_cancer'       => $this->request->getPost('familiar_cancer')            
        ];


//Iniciar la transacción de la Base de Datos
        $db = \Config\Database::connect();
        //$db->transStart(); // Para producción
        $db->transException(true)->transStart(); //Solo para desarrollo

// Actualizar Alumno
  $alumnoModel->update($id_alumno, $datosAlumno);

// Actualizar tutor
  $tutorModel->where('id_alumno', $id_alumno)->set($datosTutor)->update();

// Actualizar historial médico
  $medicoModel->where('id_alumno', $id_alumno)->set($datosMedico)->update();
    
    // Completar la transacción
    $db->transComplete();
        

    // Verificar si todo salió bien o hubo algún fallo en SQL
    if ($db->transStatus() === false) {
        return redirect()->back()->withInput()->with('error', 'Ocurrió un error al actualizar los datos. No se guardaron cambios.');
    }
        
    return redirect()->to('/direccion/alumnos/')->with('success', '¡Datos actualizados correctamente!');
  
    }
  }

  
      /**
     * Vista principal del Libro de Inscripción
     */
    public function libroInscripcion()
    {
        $grado = $this->request->getGet('grado');
        $grupo = $this->request->getGet('grupo');

        $datos = $this->obtenerDatosLibro($grado, $grupo);

        return view('direccion/alumnos/libro_inscripcion', [
            'titulo'          => 'Libro de Inscripción',
            'alumnos'         => $datos['alumnos'],
            'resumen'         => $datos['resumen'],
            'escuela'         => $datos['escuela'],
            'fechaReferencia' => $datos['fechaReferencia'],
            'gradoSeleccionado' => $grado,
            'grupoSeleccionado' => $grupo,
            'gradosDisponibles' => $datos['gradosDisponibles'],
            'gruposDisponibles' => $datos['gruposDisponibles'],
        ]);
    }

    /**
     * Descarga directa en formato CSV compatible con Excel
     */
    public function exportarLibroCsv()
    {
        $grado = $this->request->getGet('grado');
        $grupo = $this->request->getGet('grupo');

        $datos = $this->obtenerDatosLibro($grado, $grupo);
        $alumnos = $datos['alumnos'];

        $sufijo = ($grado ? "_G{$grado}" : '_Todos') . ($grupo ? "_{$grupo}" : '');
        $nombreArchivo = 'Libro_Inscripcion' . $sufijo . '_' . date('Ymd') . '.csv';

        // Encabezados HTTP para descarga
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');

        $output = fopen('php://output', 'w');

        // BOM para que Excel reconozca acentos y Ñ correctamente
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Encabezados de columnas exactos de tu tabla
        fputcsv($output, [
            'No',
            'Grado',
            'Nombre',
            'CURP',
            'Años',
            'Meses',
            'Días',
            'Sexo',
            'Grupo',
            'Tutor',
            'Colonia',
            'Calle y Núm.',
            'Localidad',
            'Municipio',
            'CP',
            'Teléfono'
        ]);

        foreach ($alumnos as $index => $al) {
            fputcsv($output, [
                $index + 1,
                $al->grado,
                $al->nombre_completo,
                $al->curp,
                $al->edad_anios,
                $al->edad_meses,
                $al->edad_dias,
                $al->sexo_alumno,
                $al->grupo,
                $al->tutor_completo,
                $al->colonia_dom,
                $al->calle_num_dom,
                $al->localidad_dom,
                $al->municipio_dom,
                $al->cp,
                $al->telefono_1 ?: $al->telefono_emer
            ]);
        }

        fclose($output);
        exit;
    }


    /**
     * Lógica centralizada para consultar alumnos activos, unir tutores,
     * calcular edad exacta y generar el resumen estadístico.
     */
    private function obtenerDatosLibro(?string $grado = null, ?string $grupo = null): array
    {
        $alumnoModel  = new \App\Models\AlumnoModel();
        $escuelaModel = new \App\Models\EscuelaModel();

        $escuela = $escuelaModel->first();
        $fechaRefStr = (!empty($escuela->fecha_referencia)) ? $escuela->fecha_referencia : date('Y-m-d');
        $fechaRef = new \DateTime($fechaRefStr);

        // Obtener grados y grupos distintos de alumnos activos para los selectores
        $gradosDisponibles = $alumnoModel->select('grado')
            ->where('fecha_baja IS NULL')
            ->where('grado !=', '')
            ->distinct()
            ->orderBy('grado', 'ASC')
            ->findColumn('grado') ?? [];

        $gruposDisponibles = $alumnoModel->select('grupo')
            ->where('fecha_baja IS NULL')
            ->where('grupo !=', '')
            ->distinct()
            ->orderBy('grupo', 'ASC')
            ->findColumn('grupo') ?? [];

        // Consulta principal con LEFT JOIN a tutores
        $builder = $alumnoModel->select('
                alumnos_inscritos.*,
                tutores.primer_apellido_tutor,
                tutores.segundo_apellido_tutor,
                tutores.nombre_tutor
            ')
            ->join('tutores', 'tutores.id_alumno = alumnos_inscritos.id_alumno', 'left')
            ->where('alumnos_inscritos.fecha_baja IS NULL');

        if (!empty($grado)) {
            $builder->where('alumnos_inscritos.grado', $grado);
        }
        if (!empty($grupo)) {
            $builder->where('alumnos_inscritos.grupo', $grupo);
        }

        // Ordenar por grado, grupo y apellidos alfabéticamente
        $builder->orderBy('alumnos_inscritos.grado', 'ASC')
                ->orderBy('alumnos_inscritos.grupo', 'ASC')
                ->orderBy('alumnos_inscritos.primer_apellido_alumno', 'ASC')
                ->orderBy('alumnos_inscritos.segundo_apellido_alumno', 'ASC')
                ->orderBy('alumnos_inscritos.nombre_alumno', 'ASC');

        $alumnos = $builder->findAll();

        // Contadores para tarjetas superiores
        $totalActivos = count($alumnos);
        $hombres = 0;
        $mujeres = 0;
        $porGrado = [];

        foreach ($alumnos as $al) {
            // Formatear nombres completos (Apellidos + Nombre)
            $al->nombre_completo = trim("{$al->primer_apellido_alumno} {$al->segundo_apellido_alumno} {$al->nombre_alumno}");
            $al->tutor_completo  = trim("{$al->primer_apellido_tutor} {$al->segundo_apellido_tutor} {$al->nombre_tutor}");

            
            // Conteo por sexo (soporta HOMBRE/MUJER, H/M y MASCULINO/FEMENINO)
            $sexo = strtoupper(trim($al->sexo_alumno ?? ''));
            if (in_array($sexo, ['H', 'HOMBRE', 'MASCULINO'])) {
                $hombres++;
                $al->sexo_corto = 'H';
            } elseif (in_array($sexo, ['M', 'MUJER', 'FEMENINO'])) {
                $mujeres++;
                $al->sexo_corto = 'M';
            } else {
                $al->sexo_corto = $sexo;
            }


            // Conteo por grado
            $g = $al->grado ?: 'S/G';
            $porGrado[$g] = ($porGrado[$g] ?? 0) + 1;

            // Cálculo exacto de Años, Meses y Días a la fecha de referencia
            if (!empty($al->fec_nac_alumno)) {
                try {
                    $nac = new \DateTime($al->fec_nac_alumno);
                    $diff = $nac->diff($fechaRef);
                    $al->edad_anios = $diff->y;
                    $al->edad_meses = $diff->m;
                    $al->edad_dias  = $diff->d;
                } catch (\Exception $e) {
                    $al->edad_anios = '-';
                    $al->edad_meses = '-';
                    $al->edad_dias  = '-';
                }
            } else {
                $al->edad_anios = '-';
                $al->edad_meses = '-';
                $al->edad_dias  = '-';
            }
        }

        return [
            'alumnos'           => $alumnos,
            'escuela'           => $escuela,
            'fechaReferencia'   => $fechaRefStr,
            'gradosDisponibles' => $gradosDisponibles,
            'gruposDisponibles' => $gruposDisponibles,
            'resumen'           => [
                'total'    => $totalActivos,
                'hombres'  => $hombres,
                'mujeres'  => $mujeres,
                'porGrado' => $porGrado,
            ],
        ];
    }



}

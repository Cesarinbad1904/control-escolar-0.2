<?php

namespace App\Controllers\Direccion;

use App\Controllers\BaseController;
use App\Models\AlumnoModel;
use App\Models\CalificacionModel;
use App\Models\EscuelaModel;

class ConstanciaController extends BaseController
{
    public function calificaciones(int $idAlumno)
    {
        $escuelaModel      = new EscuelaModel();
        $alumnoModel       = new AlumnoModel();
        $calificacionModel = new CalificacionModel();

        // 1. Obtener datos de la escuela (primer registro)
        $escuela = $escuelaModel->first();

        // 2. Obtener datos del alumno
        $alumno = $alumnoModel->find($idAlumno);
        if (!$alumno) {
            return redirect()->back()->with('error', 'No se encontró el alumno solicitado.');
        }

        // 3. Obtener calificaciones del alumno
        $calif = $calificacionModel->where('id_alumno', $idAlumno)->first();
        if (!$calif) {
            return redirect()->back()->with('error', 'El alumno aún no tiene registro de calificaciones.');
        }

        // 4. Determinar trimestres evaluados (al menos una calificación > 5)
        $p1Evaluado = max((float)$calif->asig_101, (float)$calif->asig_102, (float)$calif->asig_103, (float)$calif->asig_104) > 5;
        $p2Evaluado = max((float)$calif->asig_201, (float)$calif->asig_202, (float)$calif->asig_203, (float)$calif->asig_204) > 5;
        $p3Evaluado = max((float)$calif->asig_301, (float)$calif->asig_302, (float)$calif->asig_303, (float)$calif->asig_304) > 5;

        // 5. Calcular promedio final por campo formativo solo si los 3 periodos están evaluados
        $promedios = null;
        if ($p1Evaluado && $p2Evaluado && $p3Evaluado) {
            $promedios = [
                'lenguajes' => round(((float)$calif->asig_101 + (float)$calif->asig_201 + (float)$calif->asig_301) / 3, 1),
                'saberes'   => round(((float)$calif->asig_102 + (float)$calif->asig_202 + (float)$calif->asig_302) / 3, 1),
                'etica'     => round(((float)$calif->asig_103 + (float)$calif->asig_203 + (float)$calif->asig_303) / 3, 1),
                'humano'    => round(((float)$calif->asig_104 + (float)$calif->asig_204 + (float)$calif->asig_304) / 3, 1),
            ];
        }

        // 6. Rutas configurables de imágenes (cambia aquí los nombres de tus archivos en public/assets/img/)
        $logos = [
            'izq' => base_url('assets/img/logo_gobierno_edomex.png'),
            'der' => base_url('assets/img/logo_poder_servir.png'),
        ];

        return view('direccion/constancia_calificaciones', [
            'escuela'     => $escuela,
            'alumno'      => $alumno,
            'calif'       => $calif,
            'p1Evaluado'  => $p1Evaluado,
            'p2Evaluado'  => $p2Evaluado,
            'p3Evaluado'  => $p3Evaluado,
            'promedios'   => $promedios,
            'logos'       => $logos,
            'gradoTexto'  => $this->gradoEnTexto((int)$alumno->grado),
            'fechaTexto'  => $this->fechaEnLetras(),
            'fechaHeader' => $this->fechaEncabezado(),
            'fechaPie'    => date('Y/m/d') . '<br>' . date('H:i:s'),
        ]);
    }



    public function inscripcion(int $idAlumno)
    {
        $escuelaModel      = new EscuelaModel();
        $alumnoModel       = new AlumnoModel();
        $calificacionModel = new CalificacionModel();

        // 1. Obtener datos de la escuela (primer registro)
        $escuela = $escuelaModel->first();

        // 2. Obtener datos del alumno
        $alumno = $alumnoModel->find($idAlumno);
        if (!$alumno) {
            return redirect()->back()->with('error', 'No se encontró el alumno solicitado.');
        }

        // 3. Obtener calificaciones del alumno
        $calif = $calificacionModel->where('id_alumno', $idAlumno)->first();
        if (!$calif) {
            return redirect()->back()->with('error', 'El alumno aún no tiene registro de calificaciones.');
        }

        // 4. Determinar trimestres evaluados (al menos una calificación > 5)
        $p1Evaluado = max((float)$calif->asig_101, (float)$calif->asig_102, (float)$calif->asig_103, (float)$calif->asig_104) > 5;
        $p2Evaluado = max((float)$calif->asig_201, (float)$calif->asig_202, (float)$calif->asig_203, (float)$calif->asig_204) > 5;
        $p3Evaluado = max((float)$calif->asig_301, (float)$calif->asig_302, (float)$calif->asig_303, (float)$calif->asig_304) > 5;

        // 5. Calcular promedio final por campo formativo solo si los 3 periodos están evaluados
        $promedios = null;
        if ($p1Evaluado && $p2Evaluado && $p3Evaluado) {
            $promedios = [
                'lenguajes' => round(((float)$calif->asig_101 + (float)$calif->asig_201 + (float)$calif->asig_301) / 3, 1),
                'saberes'   => round(((float)$calif->asig_102 + (float)$calif->asig_202 + (float)$calif->asig_302) / 3, 1),
                'etica'     => round(((float)$calif->asig_103 + (float)$calif->asig_203 + (float)$calif->asig_303) / 3, 1),
                'humano'    => round(((float)$calif->asig_104 + (float)$calif->asig_204 + (float)$calif->asig_304) / 3, 1),
            ];
        }

        // 6. Rutas configurables de imágenes (cambia aquí los nombres de tus archivos en public/assets/img/)
        $logos = [
            'izq' => base_url('assets/img/logo_gobierno_edomex.png'),
            'der' => base_url('assets/img/logo_poder_servir.png'),
        ];

        return view('direccion/constancia_inscripcion', [
            'escuela'     => $escuela,
            'alumno'      => $alumno,
            'calif'       => $calif,
            'p1Evaluado'  => $p1Evaluado,
            'p2Evaluado'  => $p2Evaluado,
            'p3Evaluado'  => $p3Evaluado,
            'promedios'   => $promedios,
            'logos'       => $logos,
            'gradoTexto'  => $this->gradoEnTexto((int)$alumno->grado),
            'fechaTexto'  => $this->fechaEnLetras(),
            'fechaHeader' => $this->fechaEncabezado(),
            'fechaPie'    => date('Y/m/d') . '<br>' . date('H:i:s'),
        ]);
    }



    private function gradoEnTexto(int $grado): string
    {
        return match ($grado) {
            1 => 'primer',
            2 => 'segundo',
            3 => 'tercer',
            4 => 'cuarto',
            5 => 'quinto',
            6 => 'sexto',
            default => $grado . '°',
        };
    }


    private function fechaEncabezado(): string
    {
        $meses = [
            1 => 'ENERO', 2 => 'FEBRERO', 3 => 'MARZO', 4 => 'ABRIL',
            5 => 'MAYO', 6 => 'JUNIO', 7 => 'JULIO', 8 => 'AGOSTO',
            9 => 'SEPTIEMBRE', 10 => 'OCTUBRE', 11 => 'NOVIEMBRE', 12 => 'DICIEMBRE',
        ];

        $dia  = date('d');
        $mes  = $meses[(int)date('n')];
        $anio = date('Y');
        $hora = date('H:i:s');

        return "{$dia} DE {$mes} DE {$anio} {$hora}";
    }


    private function fechaEnLetras(): string
    {
        $diasSemana = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
        ];
        $numeros = [
            1 => 'uno', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco',
            6 => 'seis', 7 => 'siete', 8 => 'ocho', 9 => 'nueve', 10 => 'diez',
            11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince',
            16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve', 20 => 'veinte',
            21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés', 24 => 'veinticuatro', 25 => 'veinticinco',
            26 => 'veintiséis', 27 => 'veintisiete', 28 => 'veintiocho', 29 => 'veintinueve', 30 => 'treinta',
            31 => 'treinta y uno',
        ];

        $diaSem = $diasSemana[(int)date('w')];
        $diaNum = $numeros[(int)date('j')];
        $mes    = $meses[(int)date('n')];
        $anio   = (int)date('Y');

        // Conversión simple de año (2020 - 2039)
        $restoAnio = $anio - 2000;
        $anioTexto = ($restoAnio > 0 && isset($numeros[$restoAnio]))
            ? 'dos mil ' . $numeros[$restoAnio]
            : (string)$anio;

        return "{$diaSem} {$diaNum} de {$mes} de {$anioTexto}";
    }
}

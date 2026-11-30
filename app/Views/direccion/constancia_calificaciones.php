<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constancia de Calificaciones - <?= esc($alumno->curp) ?></title>
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
    <style>
        /* Configuración exacta de hoja tamaño carta para impresión */
        @page {
            size: letter portrait;
            margin: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #e5e7eb;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        .hoja-carta {
            width: 21.59cm;
            min-height: 27.94cm;
            background: #ffffff;
            margin: 1.5rem auto;
            padding: 1.3cm 1.6cm;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            box-sizing: border-box;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        @media print {
            body {
                background: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .hoja-carta {
                width: 100%;
                min-height: 100vh;
                margin: 0;
                padding: 1.2cm 1.5cm;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <!-- Barra de acciones flotante (oculta al imprimir) -->
    <div class="no-print bg-neutral-800 text-white py-3 px-6 sticky top-0 z-50 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-3">
            <button onclick="window.history.back()" class="btn btn-sm btn-ghost text-white">
                ← Regresar
            </button>
            <span class="text-sm opacity-80 hidden sm:inline">
                Vista previa de Constancia Oficial (Tamaño Carta)
            </span>
        </div>
        <button onclick="window.print()" class="btn btn-sm btn-primary gap-2">
            <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Imprimir / Guardar PDF
        </button>
    </div>

    <!-- Documento Oficial Tamaño Carta -->
    <div class="hoja-carta">
        
        <div>
            <!-- Encabezado Institucional -->
            <div class="flex justify-between items-start gap-2">
                <!-- Logo Izquierdo -->
                <div class="w-44 shrink-0">
                    <img src="<?= esc($logos['izq']) ?>" alt="Gobierno del Estado de México" class="h-14 object-contain">
                </div>

                <!-- Títulos Centrales -->
                <div class="text-center flex-1 pt-1">
                    <h1 class="text-[11px] font-bold tracking-wide uppercase text-gray-800">
                        SECRETARÍA DE EDUCACIÓN, CIENCIA, TECNOLOGÍA E INNOVACIÓN
                    </h1>
                    <h2 class="text-[11px] font-semibold uppercase text-gray-700 mt-3">
                        CONSTANCIA DE CALIFICACIONES
                    </h2>
                </div>

                <!-- Logo Derecho -->
                <div class="w-44 shrink-0 flex flex-col items-end">
                    <img src="<?= esc($logos['der']) ?>" alt="Estado de México" class="h-14 object-contain">
                </div>
            </div>

            <!-- Fecha y Ciclo Escolar -->
            <div class="text-right text-[9.5px] text-gray-600 mt-1 leading-tight">
                <p><?= esc($fechaHeader) ?></p>
                <p class="mt-0.5">CICLO ESCOLAR <?= esc($escuela->ciclo_escolar ?? '2026-2027') ?></p>
            </div>

            <!-- Nombre de la Escuela -->
            <div class="text-center my-5">
                <h3 class="text-[12px] font-bold uppercase tracking-wide text-gray-900">
                    <?= esc($escuela->nombre ?? 'NOMBRE DE LA ESCUELA') ?>
                </h3>
            </div>

            <!-- Datos del Plantel -->
            <div class="grid grid-cols-12 text-[10px] leading-relaxed text-gray-800 mb-8">
                <!-- Columna Izquierda -->
                <div class="col-span-8 grid grid-cols-12 gap-y-0.5">
                    <div class="col-span-3 font-normal text-gray-600">CCT:</div>
                    <div class="col-span-9 uppercase"><?= esc($escuela->cct ?? '') ?></div>

                    <div class="col-span-3 font-normal text-gray-600">CALLE:</div>
                    <div class="col-span-9 uppercase"><?= esc($escuela->calle_num ?? '') ?></div>

                    <div class="col-span-3 font-normal text-gray-600">COLONIA:</div>
                    <div class="col-span-9 uppercase"><?= esc($escuela->colonia ?? '') ?></div>

                    <div class="col-span-3 font-normal text-gray-600">MUNICIPIO:</div>
                    <div class="col-span-9 uppercase"><?= esc($escuela->municipio ?? '') ?></div>

                    <div class="col-span-3 font-normal text-gray-600">DIRECTOR(A):</div>
                    <div class="col-span-9 uppercase"><?= esc($escuela->nombre_director ?? '') ?></div>
                </div>

                <!-- Columna Derecha -->
                <div class="col-span-4 grid grid-cols-12 gap-y-0.5 content-start">
                    <div class="col-span-7 text-gray-600">NIVEL EDUCATIVO:</div>
                    <div class="col-span-5 uppercase">PRIMARIA</div>

                    <div class="col-span-7 text-gray-600">TURNO:</div>
                    <div class="col-span-5 uppercase"><?= esc($escuela->turno ?? '') ?></div>

                    <div class="col-span-7 text-gray-600">TELÉFONO:</div>
                    <div class="col-span-5"><?= esc($escuela->telefono ?? '') ?></div>
                </div>
            </div>

            <!-- Cuerpo del Oficio -->
            <div class="text-[11.5px] text-gray-900 space-y-3 leading-relaxed">
                <p class="uppercase">A QUIEN CORRESPONDA:</p>

                <p>
                    El(La) suscrito(a) Director(a) de la escuela citada en la referencia hace constar que el(la) alumno(a):
                </p>

                <div class="flex flex-wrap justify-center items-center gap-6 py-1 font-bold text-[12px] uppercase">
                    <span>
                        <?= esc($alumno->primer_apellido_alumno . ' ' . $alumno->segundo_apellido_alumno . ' ' . $alumno->nombre_alumno) ?>
                    </span>
                    <span>
                        CURP: <?= esc($alumno->curp) ?>
                    </span>
                </div>

                <p>
                    está inscrito(a) en el <strong class="font-bold"><?= esc($gradoTexto) ?></strong> grado, grupo <strong class="font-bold uppercase"><?= esc($alumno->grupo) ?></strong> de este ciclo escolar, y a la fecha ha obtenido las siguientes calificaciones:
                </p>
            </div>

            <!-- Tabla de Calificaciones -->
            <div class="my-6">
                <table class="w-full border-collapse border border-gray-300 text-center text-gray-800">
                    <thead>
                        <tr>
                            <th rowspan="2" class="border border-gray-300 py-3 px-2 text-[9px] font-semibold uppercase tracking-wide w-1/5 align-middle">
                                PERIODO DE EVALUACIÓN
                            </th>
                            <th colspan="4" class="border border-gray-300 py-2 px-2 text-[9px] font-semibold uppercase tracking-wide">
                                CAMPOS FORMATIVOS
                            </th>
                        </tr>
                        <tr class="text-[8px] font-semibold uppercase leading-tight">
                            <th class="border border-gray-300 py-2.5 px-2 w-1/5">LENGUAJES</th>
                            <th class="border border-gray-300 py-2.5 px-2 w-1/5">SABERES Y PENSAMIENTO<br>CIENTÍFICO</th>
                            <th class="border border-gray-300 py-2.5 px-2 w-1/5">ÉTICA, NATURALEZA Y<br>SOCIEDADES</th>
                            <th class="border border-gray-300 py-2.5 px-2 w-1/5">DE LO HUMANO Y LO<br>COMUNITARIO</th>
                        </tr>
                    </thead>
                    <tbody class="text-[11px]">
                        <!-- 1er Trimestre -->
                        <tr>
                            <td class="border border-gray-300 py-2.5 text-[10px]">1er</td>
                            <td class="border border-gray-300 py-2.5"><?= $p1Evaluado ? esc($calif->asig_101) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p1Evaluado ? esc($calif->asig_102) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p1Evaluado ? esc($calif->asig_103) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p1Evaluado ? esc($calif->asig_104) : '' ?></td>
                        </tr>

                        <!-- 2o Trimestre -->
                        <tr>
                            <td class="border border-gray-300 py-2.5 text-[10px]">2o</td>
                            <td class="border border-gray-300 py-2.5"><?= $p2Evaluado ? esc($calif->asig_201) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p2Evaluado ? esc($calif->asig_202) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p2Evaluado ? esc($calif->asig_203) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p2Evaluado ? esc($calif->asig_204) : '' ?></td>
                        </tr>

                        <!-- 3o Trimestre -->
                        <tr>
                            <td class="border border-gray-300 py-2.5 text-[10px]">3o</td>
                            <td class="border border-gray-300 py-2.5"><?= $p3Evaluado ? esc($calif->asig_301) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p3Evaluado ? esc($calif->asig_302) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p3Evaluado ? esc($calif->asig_303) : '' ?></td>
                            <td class="border border-gray-300 py-2.5"><?= $p3Evaluado ? esc($calif->asig_304) : '' ?></td>
                        </tr>

                        <!-- Promedio Final -->
                        <tr>
                            <td class="border border-gray-300 py-2.5 text-[9px] leading-tight uppercase">
                                PROMEDIO<br>FINAL
                            </td>
                            <td class="border border-gray-300 py-2.5 font-semibold">
                                <?= $promedios ? number_format($promedios['lenguajes'], 1) : '' ?>
                            </td>
                            <td class="border border-gray-300 py-2.5 font-semibold">
                                <?= $promedios ? number_format($promedios['saberes'], 1) : '' ?>
                            </td>
                            <td class="border border-gray-300 py-2.5 font-semibold">
                                <?= $promedios ? number_format($promedios['etica'], 1) : '' ?>
                            </td>
                            <td class="border border-gray-300 py-2.5 font-semibold">
                                <?= $promedios ? number_format($promedios['humano'], 1) : '' ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Párrafo de cierre -->
            <div class="text-[11.5px] text-gray-900 leading-relaxed mt-4">
                <p>
                    A petición de el(la) interesado(a) y para los fines legales que a el(la) mismo(a) convengan, se extiende la presente <strong class="font-bold">CONSTANCIA</strong>, el día <?= esc($fechaTexto) ?>.
                </p>
            </div>
        </div>

        <!-- Pie de página: Sello, Firma del Director y Fecha/Hora -->
        <div class="pt-12 pb-2">
            <div class="grid grid-cols-12 items-end text-gray-800">
                <!-- Sello de la escuela -->
                <div class="col-span-3 text-[10px] text-gray-700 leading-snug">
                    <p>Sello de la</p>
                    <p>escuela</p>
                </div>

                <!-- Firma del Director(a) -->
                <div class="col-span-6 text-center">
                    <p class="text-[10.5px] uppercase">ATENTAMENTE</p>
                    <p class="text-[10.5px] uppercase mt-0.5">DIRECTOR(A) DE LA ESCUELA</p>

                    <div class="mt-14 pt-1.5 border-t border-gray-500 mx-auto w-72">
                        <p class="text-[10.5px] uppercase font-medium">
                            <?= esc($escuela->nombre_director ?? '') ?>
                        </p>
                    </div>
                </div>

                <!-- Marca de tiempo inferior derecha -->
                <div class="col-span-3 text-right text-[9.5px] text-gray-600 leading-tight">
                    <?= $fechaPie ?>
                </div>
            </div>
        </div>

    </div>

</body>
</html>


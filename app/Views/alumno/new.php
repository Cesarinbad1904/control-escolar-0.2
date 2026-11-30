<?= $this->extend('layouts/padres_layout') ?>

<?= $this->section('content') ?>

<div class="min-h-screen bg-base-200/70 py-8 px-4">
    <div class="container mx-auto max-w-5xl space-y-6">

        <!-- Errores de validación del servidor -->
        <?= view('partials/_form-error'); ?>

        <!-- Cabecera de la Ficha de Inscripción -->
        <div class="card bg-base-100 shadow-md border border-base-200">
            <div class="card-body p-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="badge badge-primary badge-outline font-bold text-xs uppercase tracking-wider mb-1">
                            Cédula de Inscripción Escolar
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-base-content">
                            <?= esc($nombre) ?>
                        </h1>
                        <p class="text-xs sm:text-sm text-base-content/70 mt-1">
                            Completa cuidadosamente todos los campos obligatorios marcados con <span class="text-error font-bold">*</span>.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 bg-base-200/70 p-3.5 rounded-xl border border-base-300">
                        <div>
                            <span class="text-[11px] uppercase font-bold text-base-content/50 block">CURP Autorizada</span>
                            <span class="font-mono text-sm font-bold text-base-content"><?= esc($curp) ?></span>
                        </div>
                        <div class="divider divider-horizontal mx-0"></div>
                        <div>
                            <span class="text-[11px] uppercase font-bold text-base-content/50 block">Grado</span>
                            <span class="badge badge-primary font-bold text-sm"><?= esc($grado) ?>°</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario Principal -->
        <form class="space-y-6" action="<?= base_url('inscripciones/create') ?>" method="post" data-parsley-validate>
            <?= csrf_field() ?>

            <!-- Campos ocultos -->
            <input type="hidden" name="grupo" value="<?= esc($grupo) ?>" />
            <input type="hidden" name="origen" value="<?= esc($origen) ?>" />
            <input type="hidden" name="mov_i" value="<?= esc($mov_i) ?>" />
            <input type="hidden" name="fecha_alta" value="<?= esc($fecha_alta) ?>" />
            <input type="hidden" name="reprobado" value="NO" />

            <!-- ========================================================= -->
            <!-- 1. DATOS DE NACIMIENTO DEL ALUMNO                         -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6">
                    <h2 class="card-title text-base sm:text-lg text-primary border-b border-base-200 pb-2 mb-4">
                        1. Datos de Nacimiento del Alumno
                    </h2>

                    <div role="alert" class="alert alert-info text-xs sm:text-sm py-3 mb-4">
                        <svg xmlns="http://w3.org" class="h-5 w-5 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Captura el nombre y apellidos del alumno respetando el orden y la escritura exacta de su acta de nacimiento.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div class="form-control md:col-span-2">
                            <label class="label" for="curp_alumno"><span class="label-text font-semibold text-xs">CURP DEL ALUMNO (SOLO LECTURA)</span></label>
                            <input class="input input-bordered input-sm h-10 bg-base-200/70 font-mono font-bold" type="text" id="curp_alumno" name="curp_alumno" readonly value="<?= esc($curp) ?>" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="grado"><span class="label-text font-semibold text-xs">GRADO A CURSAR</span></label>
                            <input class="input input-bordered input-sm h-10 bg-base-200/70 font-bold text-center" type="text" id="grado" name="grado" readonly value="<?= esc($grado) ?>°" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="nacionalidad_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> NACIONALIDAD</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nacionalidad_alumno" name="nacionalidad_alumno" value="MEXICANA" 
                                required 
                                data-parsley-required-message="Este campo es requerido, el valor predeterminado es MEXICANA." 
                                data-parsley-maxlength="20"
                                data-parsley-maxlength-message="No debe ser mayor a 20 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-control">
                            <label class="label" for="nombre_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> NOMBRE(S) DEL ALUMNO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nombre_alumno" name="nombre_alumno" value="<?= old('nombre_alumno') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el nombre o nombres del alumno." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="primer_apellido_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PRIMER APELLIDO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="primer_apellido_alumno" name="primer_apellido_alumno" value="<?= old('primer_apellido_alumno') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el primer apellido del alumno." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="segundo_apellido_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> SEGUNDO APELLIDO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="segundo_apellido_alumno" name="segundo_apellido_alumno" value="<?= old('segundo_apellido_alumno') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el segundo apellido del alumno." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>
                </div>
            </div>

                       <!-- ========================================================= -->
            <!-- 2. DATOS DEL DOMICILIO DEL ALUMNO                         -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6">
                    <h2 class="card-title text-base sm:text-lg text-primary border-b border-base-200 pb-2 mb-4">
                        2. Domicilio Actual del Alumno
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-control">
                            <label class="label" for="entidad_dom"><span class="label-text font-semibold text-xs">ESTADO (SOLO LECTURA)</span></label>
                            <input class="input input-bordered input-sm h-10 bg-base-200/70 font-semibold" type="text" id="entidad_dom" name="entidad_dom" value="MEXICO" readonly />
                        </div>

                        <div class="form-control">
                            <label class="label" for="municipio_dom"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> MUNICIPIO</span></label>
                            <select class="select select-bordered select-sm h-10" id="municipio_dom" name="municipio_dom" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option value="TEXCOCO">TEXCOCO</option>
                                <option value="ATENCO">ATENCO</option>
                                <option value="TEPETLAOXTOC">TEPETLAOXTOC</option>
                                <option value="CHIAUTLA">CHIAUTLA</option>
                                <option value="PAPALOTLA">PAPALOTLA</option>
                                <option value="CHICONCUAC">CHICONCUAC</option>
                                <option value="TEZOYUCA">TEZOYUCA</option>
                                <option value="CHICOLOAPAN">CHICOLOAPAN</option>
                                <option value="CHIMALHUACAN">CHIMALHUACAN</option>
                                <option value="ECATEPEC">ECATEPEC</option>
                                <option value="NEZAHUALCOYOTL">NEZAHUALCOYOTL</option>
                                <option value="IXTAPALUCA">IXTAPALUCA</option>
                                <option value="ACOLMAN">ACOLMAN</option>
                                <option value="LA PAZ">LA PAZ</option>
                                <option value="TECAMAC">TECAMAC</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="localidad_dom"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> LOCALIDAD</span></label>
                            <select class="select select-bordered select-sm h-10" id="localidad_dom" name="localidad_dom" disabled required>
                                <option value="" disabled selected>Selecciona primero un municipio</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="colonia_dom"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> COLONIA</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="colonia_dom" name="colonia_dom" 
                                required
                                data-parsley-required-message="Por favor, ingrese el nombre de su colonia." 
                                data-parsley-maxlength="50"
                                data-parsley-maxlength-message="No debe ser mayor a 50 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control md:col-span-2">
                            <label class="label" for="calle_num_dom"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CALLE Y NÚMERO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="calle_num_dom" name="calle_num_dom" 
                                required
                                data-parsley-required-message="Por favor, ingrese el nombre de la calle y el número" 
                                data-parsley-maxlength="60"
                                data-parsley-maxlength-message="No debe exceder los 60 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="entre_calle_1"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ENTRE CALLE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="entre_calle_1" name="entre_calle_1" 
                                required
                                data-parsley-maxlength="40"
                                data-parsley-maxlength-message="No debe exceder los 40 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="entre_calle_2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> Y CALLE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="entre_calle_2" name="entre_calle_2" 
                                required
                                data-parsley-maxlength="40"
                                data-parsley-maxlength-message="No debe exceder los 40 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="cp"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CÓDIGO POSTAL (5 DÍGITOS)</span></label>
                            <input class="input input-bordered input-sm h-10 font-mono" type="text" id="cp" name="cp" maxlength="5" 
                                required 
                                pattern="[0-9]{5}"
                                data-parsley-pattern-message="Formato de código postal inválido." 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control md:col-span-3">
                            <label class="label" for="referencia_dom"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> REFERENCIA DOMICILIARIA (BREVE)</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="referencia_dom" name="referencia_dom" 
                                required
                                data-parsley-required-message="Por favor, ingrese una referencia domiciliaria muy breve." 
                                data-parsley-maxlength="50"
                                data-parsley-maxlength-message="No debe exceder los 50 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 3. DATOS DE CONTACTO DEL ALUMNO                           -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6">
                    <h2 class="card-title text-base sm:text-lg text-primary border-b border-base-200 pb-2 mb-4">
                        3. Teléfonos y Contacto
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-control">
                            <label class="label" for="telefono_1"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> TELÉFONO PRINCIPAL (10 DÍGITOS)</span></label>
                            <input class="input input-bordered input-sm h-10 font-mono" type="tel" id="telefono_1" name="telefono_1" maxlength="10"
                                required 
                                pattern="\d{10}"
                                data-parsley-pattern-message="Debe ser un número de 10 dígitos." 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="telefono_2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> TELÉFONO 2 (10 DÍGITOS)</span></label>
                            <input class="input input-bordered input-sm h-10 font-mono" type="tel" id="telefono_2" name="telefono_2" maxlength="10"
                                required
                                pattern="\d{10}"
                                data-parsley-pattern-message="Debe ser un número de 10 dígitos." 
                                data-parsley-notequalto="#telefono_1" 
                                data-parsley-notequalto-message="Este número ya existe en un campo anterior." 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="telefono_emer"><span class="label-text font-semibold text-xs text-error">* TELÉFONO EMERGENCIAS (10 DÍGITOS)</span></label>
                            <input class="input input-bordered input-error input-sm h-10 font-mono" type="tel" id="telefono_emer" name="telefono_emer" maxlength="10"
                                required
                                pattern="\d{10}"
                                data-parsley-pattern-message="Debe ser un número de 10 dígitos." 
                                data-parsley-notequalto="#telefono_2" 
                                data-parsley-notequalto-message="Este número ya existe en un campo anterior." 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="email_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CORREO ELECTRÓNICO</span></label>
                            <input class="input input-bordered input-sm h-10 lowercase" type="email" id="email_alumno" name="email_alumno"
                                required    
                                data-parsley-type="email"
                                data-parsley-maxlength-message="Dirección de correo inválida."  
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="rs_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> RED SOCIAL</span></label>
                            <select class="select select-bordered select-sm h-10" id="rs_alumno" name="rs_alumno" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>FACEBOOK</option>
                                <option>INSTAGRAM</option>
                                <option>X</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="rs_user_alumno"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> USUARIO DE RED SOCIAL</span></label>
                            <input class="input input-bordered input-sm h-10" type="text" id="rs_user_alumno" name="rs_user_alumno" 
                                required
                                data-parsley-maxlength="20"
                                data-parsley-maxlength-message="No debe exceder los 20 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 4. DATOS COMPLEMENTARIOS Y RECURSOS                       -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6">
                    <h2 class="card-title text-base sm:text-lg text-primary border-b border-base-200 pb-2 mb-4">
                        4. Datos Complementarios y Recursos en el Hogar
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-5">
                        <div class="form-control">
                            <label class="label" for="num_personas"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PERSONAS EN CASA</span></label>
                            <input class="input input-bordered input-sm h-10" type="number" min="1" id="num_personas" name="num_personas" 
                                required
                                data-parsley-type="number" 
                                data-parsley-number-message="Debe ser un número." />
                        </div>

                        <div class="form-control">
                            <label class="label" for="vive_con"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿CON QUIÉN VIVE?</span></label>
                            <select class="select select-bordered select-sm h-10" id="vive_con" name="vive_con" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>MAMA</option>
                                <option>PAPA</option>
                                <option>AMBOS</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="sosten_econ"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> SOSTÉN ECONÓMICO</span></label>
                            <select class="select select-bordered select-sm h-10" id="sosten_econ" name="sosten_econ" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>MAMA</option>
                                <option>PAPA</option>
                                <option>AMBOS</option>
                            </select>
                        </div>

                        <div class="form-control md:col-span-2">
                            <label class="label" for="nombre_escuela_procedencia"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ESCUELA DE PROCEDENCIA</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nombre_escuela_procedencia" name="nombre_escuela_procedencia" value="<?= esc($nombre_escuela) ?>"
                                required
                                data-parsley-maxlength="40"
                                data-parsley-maxlength-message="No debe exceder los 40 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="anios_prescolar"><span class="label-text font-semibold text-xs">AÑOS EN PREESCOLAR</span></label>
                            <select class="select select-bordered select-sm h-10" id="anios_prescolar" name="anios_prescolar">
                                <option value="3" selected>3 AÑOS</option>
                                <option value="2">2 AÑOS</option>
                                <option value="1">1 AÑO</option>
                                <option value="0">0 AÑOS</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 rounded-xl border border-base-200">
                        <p class="text-xs font-bold uppercase text-base-content/70 mb-3">Recursos tecnológicos con los que cuenta el alumno en casa:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2 text-xs">
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="computadora" value="SI">
                                <span class="font-medium">Computadora / Laptop</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="tablet" value="SI">
                                <span class="font-medium">Tablet</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="internet_casa" value="SI">
                                <span class="font-medium">Internet en Casa</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="internet_movil" value="SI">
                                <span class="font-medium">Internet en Celular</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="tv_paga" value="SI">
                                <span class="font-medium">TV de Paga</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="tv_abierta" value="SI">
                                <span class="font-medium">TV Abierta</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-primary checkbox-xs" name="radio" value="SI">
                                <span class="font-medium">Radio</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 5. DATOS DEL TUTOR PRINCIPAL                              -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6">
                    <h2 class="card-title text-base sm:text-lg text-primary border-b border-base-200 pb-2 mb-4">
                        5. Datos del Tutor Principal
                    </h2>

                    <div role="alert" class="alert alert-success text-xs sm:text-sm py-3 mb-4">
                        <svg xmlns="http://w3.org" class="h-5 w-5 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Capture el nombre y apellidos del tutor respetando el orden y la escritura que aparecen en su acta de nacimiento.</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-control md:col-span-2">
                            <label class="label" for="curp_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CURP DEL TUTOR</span></label>
                            <input class="input input-bordered input-sm h-10 font-mono uppercase" type="text" id="curp_tutor" name="curp_tutor" maxlength="18"
                                required 
                                data-parsley-pattern="/^[A-Z]{1}[XAEIOU]{1}[A-Z]{2}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|1[0-9]|2[0-9]|3[0-1])[HM]{1}(AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[0-9A-Z]{1}[0-9]{1}$/i"
                                data-parsley-pattern-message="Formato de CURP inválido." 
                                data-parsley-notequalto="#curp_alumno" 
                                data-parsley-notequalto-message="Esta CURP ya existe en otro campo."
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="nacionalidad_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> NACIONALIDAD</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nacionalidad_tutor" name="nacionalidad_tutor" value="MEXICANA" 
                                required 
                                data-parsley-required-message="Este campo es requerido, el valor predeterminado es MEXICANA." 
                                data-parsley-maxlength="20"
                                data-parsley-maxlength-message="No debe ser mayor a 20 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="nombre_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> NOMBRE(S)</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nombre_tutor" name="nombre_tutor" value="<?= old('nombre_tutor') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el nombre o nombres del tutor." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="primer_apellido_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PRIMER APELLIDO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="primer_apellido_tutor" name="primer_apellido_tutor" value="<?= old('primer_apellido_tutor') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el primer apellido del tutor." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="segundo_apellido_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> SEGUNDO APELLIDO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="segundo_apellido_tutor" name="segundo_apellido_tutor" value="<?= old('segundo_apellido_tutor') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el segundo apellido del tutor." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="parentesco_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PARENTESCO</span></label>
                            <select class="select select-bordered select-sm h-10" id="parentesco_tutor" name="parentesco_tutor" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>MADRE</option><option>PADRE</option><option>ABUELO</option><option>ABUELA</option>
                                <option>TIO</option><option>TIA</option><option>HERMANO</option><option>HERMANA</option>
                                <option>PRIMO</option><option>PRIMA</option><option>MADRINA</option><option>PADRINO</option>
                                <option>CUÑADO</option><option>CUÑADA</option><option>VECINO</option><option>VECINA</option>
                                <option>AMIGO</option><option>AMIGA</option>
                            </select>
                        </div>

                        <div class="form-control md:col-span-2">
                            <label class="label" for="ocupacion_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> OCUPACIÓN</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="ocupacion_tutor" name="ocupacion_tutor" 
                                required
                                data-parsley-maxlength="30"
                                data-parsley-maxlength-message="No debe exceder los 30 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="estudios_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> GRADO MÁXIMO DE ESTUDIOS</span></label>
                            <select class="select select-bordered select-sm h-10" id="estudios_tutor" name="estudios_tutor" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>NINGUNO</option><option>PRIMARIA</option><option>SECUNDARIA</option>
                                <option>PREPARATORIA</option><option>BACHILLERATO TECNICO</option>
                                <option>LICENCIATURA</option><option>MAESTRIA</option><option>DOCTORADO</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="salario_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> INGRESO MENSUAL</span></label>
                            <select class="select select-bordered select-sm h-10" id="salario_tutor" name="salario_tutor" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>NINGUNO</option>
                                <option>MENOS DE UN SALARIO MÍNIMO</option>
                                <option>DE 1 A 2 SALARIOS MÍNIMOS</option>
                                <option>DE 2 A 3 SALARIOS MÍNIMOS</option>
                                <option>DE 3 A 5 SALARIOS MÍNIMOS</option>
                                <option>MÁS DE 5 SALARIOS MÍNIMOS</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="estado_civil_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ESTADO CIVIL</span></label>
                            <select class="select select-bordered select-sm h-10" id="estado_civil_tutor" name="estado_civil_tutor" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>CASADO</option><option>CASADA</option><option>DIVORCIADO</option><option>DIVORCIADA</option>
                                <option>SOLTERO</option><option>SOLTERA</option><option>UNION LIBRE</option>
                                <option>VIUDO</option><option>VIUDA</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="email_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CORREO ELECTRÓNICO</span></label>
                            <input class="input input-bordered input-sm h-10 lowercase" type="email" id="email_tutor" name="email_tutor"
                                required    
                                data-parsley-type="email"
                                data-parsley-maxlength-message="Dirección de correo inválida." 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="rs_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> RED SOCIAL</span></label>
                            <select class="select select-bordered select-sm h-10" id="rs_tutor" name="rs_tutor" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>FACEBOOK</option>
                                <option>INSTAGRAM</option>
                                <option>X</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="rs_user_tutor"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> USUARIO DE LA RED SOCIAL</span></label>
                            <input class="input input-bordered input-sm h-10" type="text" id="rs_user_tutor" name="rs_user_tutor" 
                                required
                                data-parsley-maxlength="20"
                                data-parsley-maxlength-message="No debe exceder los 20 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 6. DATOS DEL SEGUNDO TUTOR                                -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6">
                    <h2 class="card-title text-base sm:text-lg text-primary border-b border-base-200 pb-2 mb-4">
                        6. Datos del Segundo Tutor
                    </h2>

                    <div role="alert" class="alert alert-success text-xs sm:text-sm py-3 mb-4">
                        <svg xmlns="http://w3.org" class="h-5 w-5 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Capture el nombre y apellidos del segundo tutor respetando el orden y la escritura que aparecen en su acta de nacimiento.</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-control md:col-span-3">
                            <label class="label" for="curp_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CURP DEL SEGUNDO TUTOR</span></label>
                            <input class="input input-bordered input-sm h-10 font-mono uppercase max-w-md" type="text" id="curp_tutor2" name="curp_tutor2" maxlength="18"
                                required 
                                data-parsley-pattern="/^[A-Z]{1}[XAEIOU]{1}[A-Z]{2}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|1[0-9]|2[0-9]|3[0-1])[HM]{1}(AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[0-9A-Z]{1}[0-9]{1}$/i"
                                data-parsley-pattern-message="Formato de CURP inválido." 
                                data-parsley-notequalto="#curp_tutor" 
                                data-parsley-notequalto-message="Esta CURP ya existe en otro campo."
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="nombre_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> NOMBRE(S)</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nombre_tutor2" name="nombre_tutor2" value="<?= old('nombre_tutor2') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el nombre o nombres del segundo tutor." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="primer_apellido_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PRIMER APELLIDO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="primer_apellido_tutor2" name="primer_apellido_tutor2" value="<?= old('primer_apellido_tutor2') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el primer apellido del segundo tutor." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="segundo_apellido_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> SEGUNDO APELLIDO</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="segundo_apellido_tutor2" name="segundo_apellido_tutor2" value="<?= old('segundo_apellido_tutor2') ?>" 
                                required 
                                data-parsley-required-message="Ingrese el segundo apellido del segundo tutor." 
                                data-parsley-maxlength="25"
                                data-parsley-maxlength-message="No debe ser mayor a 25 caracteres"
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="parentesco_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PARENTESCO</span></label>
                            <select class="select select-bordered select-sm h-10" id="parentesco_tutor2" name="parentesco_tutor2" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>MADRE</option><option>PADRE</option><option>ABUELO</option><option>ABUELA</option>
                                <option>TIO</option><option>TIA</option><option>HERMANO</option><option>HERMANA</option>
                                <option>PRIMO</option><option>PRIMA</option><option>MADRINA</option><option>PADRINO</option>
                                <option>CUÑADO</option><option>CUÑADA</option><option>VECINO</option><option>VECINA</option>
                                <option>AMIGO</option><option>AMIGA</option>
                            </select>
                        </div>

                        <div class="form-control md:col-span-2">
                            <label class="label" for="ocupacion_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> OCUPACIÓN</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="ocupacion_tutor2" name="ocupacion_tutor2" 
                                required
                                data-parsley-maxlength="30"
                                data-parsley-maxlength-message="No debe exceder los 30 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="estudios_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> GRADO MÁXIMO DE ESTUDIOS</span></label>
                            <select class="select select-bordered select-sm h-10" id="estudios_tutor2" name="estudios_tutor2" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>NINGUNO</option><option>PRIMARIA</option><option>SECUNDARIA</option>
                                <option>PREPARATORIA</option><option>BACHILLERATO TECNICO</option>
                                <option>LICENCIATURA</option><option>MAESTRIA</option><option>DOCTORADO</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="salario_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> INGRESO MENSUAL</span></label>
                            <select class="select select-bordered select-sm h-10" id="salario_tutor2" name="salario_tutor2" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>NINGUNO</option>
                                <option>MENOS DE UN SALARIO MÍNIMO</option>
                                <option>DE 1 A 2 SALARIOS MÍNIMOS</option>
                                <option>DE 2 A 3 SALARIOS MÍNIMOS</option>
                                <option>DE 3 A 5 SALARIOS MÍNIMOS</option>
                                <option>MÁS DE 5 SALARIOS MÍNIMOS</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="estado_civil_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ESTADO CIVIL</span></label>
                            <select class="select select-bordered select-sm h-10" id="estado_civil_tutor2" name="estado_civil_tutor2" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>CASADO</option><option>CASADA</option><option>DIVORCIADO</option><option>DIVORCIADA</option>
                                <option>SOLTERO</option><option>SOLTERA</option><option>UNION LIBRE</option>
                                <option>VIUDO</option><option>VIUDA</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="email_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> CORREO ELECTRÓNICO</span></label>
                            <input class="input input-bordered input-sm h-10 lowercase" type="email" id="email_tutor2" name="email_tutor2"
                                required    
                                data-parsley-type="email"
                                data-parsley-maxlength-message="Dirección de correo inválida." 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="rs_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> RED SOCIAL</span></label>
                            <select class="select select-bordered select-sm h-10" id="rs_tutor2" name="rs_tutor2" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option>FACEBOOK</option>
                                <option>INSTAGRAM</option>
                                <option>X</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="rs_user_tutor2"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> USUARIO RED SOCIAL</span></label>
                            <input class="input input-bordered input-sm h-10" type="text" id="rs_user_tutor2" name="rs_user_tutor2" 
                                required
                                data-parsley-maxlength="20"
                                data-parsley-maxlength-message="No debe exceder los 20 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="responsabilidad"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> RESPONSABILIDAD DEL MENOR</span></label>
                            <select class="select select-bordered select-sm h-10" id="responsabilidad" name="responsabilidad">
                                <option value="SI" selected>SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="recoge"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿RECOGE AL MENOR?</span></label>
                            <select class="select select-bordered select-sm h-10" id="recoge" name="recoge">
                                <option value="SI" selected>SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

                       <!-- ========================================================= -->
            <!-- 7. DATOS DE SALUD E HISTORIAL MÉDICO                      -->
            <!-- ========================================================= -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6 space-y-6">
                    <h2 class="card-title text-base sm:text-lg text-error border-b border-base-200 pb-2">
                        7. Datos de Salud e Historial Médico del Alumno
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="form-control">
                            <label class="label" for="estatura"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ESTATURA (CM)</span></label>
                            <input class="input input-bordered input-sm h-10" type="number" id="estatura" name="estatura" 
                                required
                                data-parsley-range="[100, 165]"
                                data-parsley-range-message="El valor debe estar entre 100 y 165."
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="peso"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> PESO (KG)</span></label>
                            <input class="input input-bordered input-sm h-10" type="number" id="peso" name="peso" 
                                required
                                data-parsley-range="[15, 65]"
                                data-parsley-range-message="El valor debe estar entre 15 y 65."
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="talla_zapato"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> TALLA ZAPATO (CM)</span></label>
                            <input class="input input-bordered input-sm h-10" type="number" min="18" max="25" step="1" id="talla_zapato" name="talla_zapato" 
                                required
                                data-parsley-range="[18, 25]"
                                data-parsley-range-message="El valor debe estar entre 18 y 25."
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="tipo_sangre"><span class="label-text font-semibold text-xs">TIPO DE SANGRE</span></label>
                            <select class="select select-bordered select-sm h-10" id="tipo_sangre" name="tipo_sangre">
                                <option value="NR" selected>NO REPORTADO</option>
                                <option value="O-">O-</option><option value="O+">O+</option>
                                <option value="A-">A-</option><option value="A+">A+</option>
                                <option value="B-">B-</option><option value="B+">B+</option>
                                <option value="AB-">AB-</option><option value="AB+">AB+</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-base-200/50 p-4 rounded-xl border border-base-200">
                        <div>
                            <span class="text-xs font-bold block mb-2">¿USA ZAPATO ORTOPÉDICO?</span>
                            <div class="flex gap-4 text-xs">
                                <label class="label cursor-pointer gap-1.5">
                                    <input type="radio" name="zapato_orto" class="radio radio-secondary radio-xs" value="NO" checked>
                                    <span>NO</span>
                                </label>
                                <label class="label cursor-pointer gap-1.5">
                                    <input type="radio" name="zapato_orto" class="radio radio-secondary radio-xs" value="SI">
                                    <span>SI</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-bold block mb-2">¿USA LENTES?</span>
                            <div class="flex gap-4 text-xs">
                                <label class="label cursor-pointer gap-1.5">
                                    <input type="radio" name="lentes" class="radio radio-secondary radio-xs" value="NO" checked>
                                    <span>NO</span>
                                </label>
                                <label class="label cursor-pointer gap-1.5">
                                    <input type="radio" name="lentes" class="radio radio-secondary radio-xs" value="SI">
                                    <span>SI</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-control">
                            <label class="label pt-0" for="vacunas"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ESQUEMA DE VACUNACIÓN</span></label>
                            <select class="select select-bordered select-sm h-10" id="vacunas" name="vacunas" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option value="COMPLETAS HASTA LOS 3 AÑOS">COMPLETAS HASTA LOS 3 AÑOS</option>
                                <option value="COMPLETAS HASTA LOS 6 AÑOS">COMPLETAS HASTA LOS 6 AÑOS</option>
                                <option value="COMPLETAS HASTA LOS 11 AÑOS O 5° DE PRIMARIA">COMPLETAS HASTA LOS 11 AÑOS O 5° DE PRIMARIA</option>
                                <option value="VACUNAS INCOMPLETAS">VACUNAS INCOMPLETAS</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 rounded-xl border border-base-200 space-y-4">
                        <p class="text-xs font-bold uppercase text-base-content/70">Dispositivos de apoyo que utiliza (Seleccione si aplica):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 text-xs">
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-success checkbox-xs" name="apoyo_1" value="SI">
                                <span>Dispositivos de ayuda visual</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-success checkbox-xs" name="apoyo_2" value="SI">
                                <span>Audífonos</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-success checkbox-xs" name="apoyo_3" value="SI">
                                <span>Ayuda para la movilidad</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-success checkbox-xs" name="apoyo_4" value="SI">
                                <span>Prótesis</span>
                            </label>
                            <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                <input type="checkbox" class="checkbox checkbox-success checkbox-xs" name="apoyo_5" value="SI">
                                <span>Silla de ruedas</span>
                            </label>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-control">
                                <label class="label" for="otro_apoyo"><span class="label-text font-semibold text-xs">OTRO APOYO</span></label>
                                <input class="input input-bordered input-sm h-10 uppercase" type="text" id="otro_apoyo" name="otro_apoyo" placeholder="OPCIONAL" />
                            </div>
                            <div class="form-control">
                                <label class="label" for="discapacidad"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> DISCAPACIDAD</span></label>
                                <input class="input input-bordered input-sm h-10 uppercase" type="text" id="discapacidad" name="discapacidad" value="NINGUNA" required />
                            </div>
                        </div>
                    </div>

                                       <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        <div class="form-control">
                            <label class="label" for="covid"><span class="label-text font-semibold text-xs">¿HA PADECIDO COVID?</span></label>
                            <select class="select select-bordered select-sm h-10" id="covid" name="covid">
                                <option value="NO" selected>NO</option>
                                <option value="SI">SI</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="covid_dosis"><span class="label-text font-semibold text-xs">VACUNA CONTRA COVID-19</span></label>
                            <select class="select select-bordered select-sm h-10" id="covid_dosis" name="covid_dosis">
                                <option value="NINGUNA" selected>NINGUNA</option>
                                <option value="PRIMERA DOSIS">PRIMERA DOSIS</option>
                                <option value="SEGUNDA DOSIS">SEGUNDA DOSIS</option>
                                <option value="TERCERA DOSIS">TERCERA DOSIS</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label" for="institucion_dh"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> INSTITUCIÓN DERECHOHABIENCIA</span></label>
                            <select class="select select-bordered select-sm h-10" id="institucion_dh" name="institucion_dh" required>
                                <option value="" disabled selected>SELECCIONAR</option>
                                <option value="ISSEMYM">ISSEMYM</option>
                                <option value="ISSSTE">ISSSTE</option>
                                <option value="IMSS">IMSS</option>
                                <option value="SEGURO POPULAR">SEGURO POPULAR</option>
                                <option value="OTRO">OTRO</option>
                            </select>
                        </div>

                        <div class="form-control md:col-span-2">
                            <label class="label" for="nombre_medico"><span class="label-text font-semibold text-xs">NOMBRE DEL MÉDICO FAMILIAR (OPCIONAL)</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="nombre_medico" name="nombre_medico" placeholder="OPCIONAL" 
                                data-parsley-maxlength="50"
                                data-parsley-maxlength-message="No debe exceder los 50 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="tel_medico"><span class="label-text font-semibold text-xs">TELÉFONO MÉDICO (10 DÍGITOS)</span></label>
                            <input class="input input-bordered input-sm h-10 font-mono" type="tel" id="tel_medico" name="tel_medico" maxlength="10" placeholder="OPCIONAL" 
                                pattern="\d{10}"
                                data-parsley-pattern-message="Debe ser un número de 10 dígitos." 
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-control">
                            <label class="label" for="ultimas_enfermedades"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ENFERMEDADES ÚLTIMOS 12 MESES (Máx. 150)</span></label>
                            <textarea class="textarea textarea-bordered h-24 text-xs uppercase" id="ultimas_enfermedades" name="ultimas_enfermedades" 
                                required 
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup">NINGUNA</textarea>
                        </div>

                        <div class="form-control">
                            <label class="label" for="enfermedades_frecuentes"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ENFERMEDADES FRECUENTES (Máx. 150)</span></label>
                            <textarea class="textarea textarea-bordered h-24 text-xs uppercase" id="enfermedades_frecuentes" name="enfermedades_frecuentes" 
                                required
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup">NINGUNA</textarea>
                        </div>

                        <div class="form-control">
                            <label class="label" for="recomendaciones"><span class="label-text font-semibold text-xs">RECOMENDACIONES ESPECIALES (Máx. 200)</span></label>
                            <textarea class="textarea textarea-bordered h-24 text-xs uppercase" id="recomendaciones" name="recomendaciones" 
                                data-parsley-maxlength="200"
                                data-parsley-maxlength-message="No debe exceder los 200 caracteres" 
                                data-parsley-trigger="keyup">NINGUNA</textarea>
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 rounded-xl border border-base-200 space-y-4">
                        <p class="text-xs font-bold uppercase text-base-content/70">¿Su hijo(a) padece alguna de las siguientes enfermedades? (Seleccione en caso afirmativo):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2 text-xs">
                            <?php
                                $padecimientos = [
                                    'sobrepeso'        => 'Sobrepeso u obesidad',
                                    'corazon'          => 'Enfermedad del corazón',
                                    'bronquitis'       => 'Bronquitis',
                                    'hemorragias'      => 'Hemorragias',
                                    'epilepsia'        => 'Epilepsia / Convulsiones',
                                    'fiebre_reumatica' => 'Fiebre reumática',
                                    'cancer'           => 'Cáncer',
                                    'diabetes'         => 'Diabetes',
                                    'amigdalitis'      => 'Amigdalitis',
                                    'anemia'           => 'Anemia',
                                    'hepatitis'        => 'Hepatitis',
                                    'neoplasias'       => 'Neoplasias',
                                ];
                            ?>
                            <?php foreach ($padecimientos as $campo => $etiqueta): ?>
                                <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                    <input type="checkbox" class="checkbox checkbox-secondary checkbox-xs" name="<?= $campo ?>" value="SI">
                                    <span><?= $etiqueta ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="form-control">
                            <label class="label" for="enfermedad_cronica"><span class="label-text font-semibold text-xs">¿OTRAS ENFERMEDADES CRÓNICAS? ESPECIFIQUE (Máx. 200 caracteres)</span></label>
                            <textarea class="textarea textarea-bordered h-20 text-xs uppercase" id="enfermedad_cronica" name="enfermedad_cronica" 
                                data-parsley-maxlength="200"
                                data-parsley-maxlength-message="No debe exceder los 200 caracteres" 
                                data-parsley-trigger="keyup">NINGUNA</textarea>
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 rounded-xl border border-base-200">
                        <p class="text-xs font-bold uppercase text-base-content/70 mb-3">Ha detectado que el (la) niño(a): (Seleccione en caso afirmativo):</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                            <?php
                                $detecciones = [
                                    'dificultad_dormir'   => '¿Tiene dificultad para dormir bien durante la noche?',
                                    'fiebre_frecuente'    => '¿Le da fiebre con frecuencia?',
                                    'falta_aire'          => '¿Le falta aire después de hacer ejercicio?',
                                    'dolor_piernas'       => '¿Le duelen las piernas por la noche?',
                                    'desmayos_frecuentes' => '¿Se desmaya con frecuencia?',
                                    'transfusion'         => '¿Ha recibido alguna vez transfusión sanguínea?',
                                    'impedimento'         => '¿Tiene impedimento para realizar actividades deportivas?',
                                ];
                            ?>
                                                       <?php foreach ($detecciones as $campo => $pregunta): ?>
                                <label class="label cursor-pointer justify-start gap-2 bg-base-100 px-3 py-2 rounded-lg border border-base-200">
                                    <input type="checkbox" class="checkbox checkbox-secondary checkbox-xs" name="<?= $campo ?>" value="SI">
                                    <span><?= $pregunta ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Alergias e Intervenciones -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-control">
                            <label class="label" for="alergia_medicamento"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿ES ALÉRGICO A ALGÚN MEDICAMENTO? ESPECIFIQUE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="alergia_medicamento" name="alergia_medicamento" value="NO" 
                                required
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="alergia_alimento"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿ES ALÉRGICO A ALGÚN ALIMENTO O BEBIDA? ESPECIFIQUE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="alergia_alimento" name="alergia_alimento" value="NO" 
                                required
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="hemorragias_frecuentes"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿PRESENTA HEMORRAGIAS FRECUENTES? ESPECIFIQUE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="hemorragias_frecuentes" name="hemorragias_frecuentes" value="NO" 
                                required
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control">
                            <label class="label" for="intervencion_quirurgica"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿HA SIDO INTERVENIDO QUIRÚRGICAMENTE? ESPECIFIQUE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="intervencion_quirurgica" name="intervencion_quirurgica" value="NO" 
                                required
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>

                        <div class="form-control md:col-span-2">
                            <label class="label" for="antecedente_medico"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> ¿ANTECEDENTE MÉDICO QUE LE PROHÍBA ACTIVIDAD FÍSICA? ESPECIFIQUE</span></label>
                            <input class="input input-bordered input-sm h-10 uppercase" type="text" id="antecedente_medico" name="antecedente_medico" value="NO" 
                                required
                                data-parsley-maxlength="150"
                                data-parsley-maxlength-message="No debe exceder los 150 caracteres" 
                                data-parsley-trigger="keyup" />
                        </div>
                    </div>

                    <!-- Antecedentes Hereditarios -->
                    <div class="pt-2 border-t border-base-200">
                        <h3 class="text-sm font-bold uppercase text-base-content/80 mb-3">Antecedentes Hereditarios del Alumno(a)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-control">
                                <label class="label" for="familiar_diabetes"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> FAMILIAR DIABÉTICO (ESPECIFIQUE PARENTESCO)</span></label>
                                <input class="input input-bordered input-sm h-10 uppercase" type="text" id="familiar_diabetes" name="familiar_diabetes" value="NINGUNO" 
                                    required
                                    data-parsley-maxlength="50"
                                    data-parsley-maxlength-message="No debe exceder los 50 caracteres" 
                                    data-parsley-trigger="keyup" />
                            </div>

                            <div class="form-control">
                                <label class="label" for="familiar_corazon"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> FAMILIAR ENFERMO DEL CORAZÓN (PARENTESCO)</span></label>
                                <input class="input input-bordered input-sm h-10 uppercase" type="text" id="familiar_corazon" name="familiar_corazon" value="NINGUNO" 
                                    required
                                    data-parsley-maxlength="50"
                                    data-parsley-maxlength-message="No debe exceder los 50 caracteres" 
                                    data-parsley-trigger="keyup" />
                            </div>

                            <div class="form-control">
                                <label class="label" for="familiar_hipertension"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> FAMILIAR HIPERTENSO (ESPECIFIQUE PARENTESCO)</span></label>
                                <input class="input input-bordered input-sm h-10 uppercase" type="text" id="familiar_hipertension" name="familiar_hipertension" value="NINGUNO" 
                                    required
                                    data-parsley-maxlength="50"
                                    data-parsley-maxlength-message="No debe exceder los 50 caracteres" 
                                    data-parsley-trigger="keyup" />
                            </div>

                            <div class="form-control">
                                <label class="label" for="familiar_cancer"><span class="label-text font-semibold text-xs"><span class="text-error">*</span> FAMILIAR ENFERMO DE CÁNCER (PARENTESCO)</span></label>
                                <input class="input input-bordered input-sm h-10 uppercase" type="text" id="familiar_cancer" name="familiar_cancer" value="NINGUNO" 
                                    required
                                    data-parsley-maxlength="50"
                                    data-parsley-maxlength-message="No debe exceder los 50 caracteres" 
                                    data-parsley-trigger="keyup" />
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Botón de Envío -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-base-content/70">
                        Al presionar <strong>Enviar Inscripción</strong> confirmas que los datos proporcionados son verídicos.
                    </p>
                    <button type="submit" class="btn btn-success text-white btn-wide gap-2 text-base">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Enviar Inscripción
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
// Código para mostrar las localidades según el municipio seleccionado
document.getElementById('municipio_dom').addEventListener('change', function() {
    const nombreMunicipio = this.value;
    const selectLocalidad = document.getElementById('localidad_dom');

    selectLocalidad.innerHTML = '<option value="">-- Selecciona una localidad --</option>';
    
    if (nombreMunicipio === '') {
        selectLocalidad.disabled = true;
        return;
    }

    fetch(`<?= base_url('api/localidades/') ?>${encodeURIComponent(nombreMunicipio)}`)
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                selectLocalidad.disabled = false;
                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.localidad;
                    option.textContent = item.localidad;
                    selectLocalidad.appendChild(option);
                });
            } else {
                selectLocalidad.disabled = true;
                selectLocalidad.innerHTML = '<option value="">No se encontraron localidades</option>';
            }
        })
        .catch(error => {
            console.error('Error al cargar las localidades:', error);
        });
});
</script>

<?= $this->endSection() ?>







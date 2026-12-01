<?= $this->extend('layouts/padres_layout') ?>

<?= $this->section('content') ?>
<div class="flex flex-col items-center justify-center min-h-[calc(100vh-8rem)] px-4 py-6">
    
    <!-- Título principal sugerido -->
    <header class="text-center max-w-2xl mb-6">
        <div class="badge badge-primary badge-outline font-medium mb-3">
            Portal de Trámites Escolares
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-base-content">
            Registro, actualización y descarga de comprobantes
        </h1>
    </header>

    <!-- Tarjeta del formulario -->
    <div class="card w-full max-w-md bg-base-100 shadow-xl border border-base-300">
        <div class="card-body">
            <div class="text-center mb-4">
                <!-- Se ajusta a h2 para mantener una jerarquía semántica correcta (SEO y accesibilidad) -->
                <h2 class="text-xl font-bold text-primary">Inscripciones y reinscripciones</h2>
                <p class="text-sm text-base-content/70 mt-1">
                  Capture los 18 caracteres de la CURP del alumno tal como figuran en su constancia oficial (sin espacios).
                </p>
            </div>



            <form action="<?= base_url('inscripciones/buscar_inscrito') ?>" method="POST" class="space-y-4" data-parsley-validate>
                <?= csrf_field() ?>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend font-semibold text-base">CURP del Alumno</legend>
                    <input 
                        type="text" 
                        name="curp" 
                        value="<?= old('curp') ?>"
                        class="input input-bordered w-full uppercase font-mono tracking-wider text-center text-lg"
                        oninput="this.value = this.value.toUpperCase()" autofocus
                        required 
                        data-parsley-pattern="/^[A-Z]{1}[XAEIOU]{1}[A-Z]{2}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|1[0-9]|2[0-9]|3[0-1])[HM]{1}(AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[0-9A-Z]{1}[0-9]{1}$/i"
                        data-parsley-pattern-message="Formato de CURP inválido." 
                        data-parsley-trigger="keyup" />

                    <p class="fieldset-label text-xs text-base-content/60">La clave debe contener exactamente 18 caracteres.</p>
                </fieldset>

                <button type="submit" class="btn btn-primary w-full text-base">
                    Consultar
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

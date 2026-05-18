<link rel="stylesheet" href="<?= BASE ?>views/dist/css/estilosAtenderCitas.css">
<!-- Font Awesome (si no está ya incluido) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.ficha-paciente {
    background: #ffffff;
    border-radius: 15px;
    padding: 25px 60px;
    /* Aumenta el padding lateral */
    max-width: 100%;
    margin: 0 auto;
    font-family: 'Segoe UI', sans-serif;
}

.foto-cuadrada {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border: none;
    box-shadow: none;
    border-radius: 0 !important;
    /* elimina cualquier redondeo */
}


.ficha-paciente .foto {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border: none;
    box-shadow: none;
    border-radius: 0 !important;
}

.ficha-paciente .nombre-foto {
    font-weight: 600;
    margin-top: 10px;
    color: #007bff;
    font-size: 1.1rem;
}

.fila-dato {
    display: flex;
    margin-bottom: 12px;
}

.label-campo {
    min-width: 140px;
    font-weight: bold;
    color: #333;
    padding-right: 10px;
    text-align: right;
}

.valor-campo {
    flex: 1;
    border-bottom: 1.5px solid #007bff66;
    padding-bottom: 3px;
    color: #222;
}

@media (min-width: 768px) {
    .ficha-paciente .row-cols-datos {
        display: flex;
        justify-content: space-between;
        gap: 50px;
        /* Separación horizontal entre columnas */
    }
}

@media (max-width: 768px) {
    .fila-dato {
        flex-direction: column;
    }

    .label-campo {
        text-align: left;
        margin-bottom: 4px;
    }

    .valor-campo {
        width: 100%;
    }
}

.card-expandible {
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.4s ease;
}

.card-expandible.activa {
    max-height: 1000px;
    /* suficiente para que abra completo */
    opacity: 1;
    transform: translateY(0);
}
</style>



<br>


<!-- <div class="content">
    <div class="container-fluid">
        <div class="row">





        </div>
    </div>
</div>
 -->

<div class="col-12">
    <div class="content">
        <div class="container-fluid">
            <div class="card">

                <div class="card-header d-flex p-0">
                    <h2 class="card-title p-3"> <i class="fas fa-user text-primary"></i> | <span id="nombres-apellidos">
                        </span></h2>
                    <ul class="nav nav-pills ml-auto p-2">
                        <li class="nav-item">
                            <a class="nav-link ">
                                ATENCION MEDICA
                            </a>
                        </li>


                    </ul>

                    <ul class="nav nav-pills ml-auto p-2">
                        <li class="nav-item">
                            <a class="nav-link ">
                                <button id="toggleFicha" class="btn btn-outline-primary mb-3">
                                    Ver Ficha del Paciente
                                </button>
                            </a>
                        </li>


                    </ul>






                </div>






                <div class="row card-expandible">
                    <!-- Ficha del paciente (50%) -->
                    <div class="col-md-6">
                        <div class="ficha-paciente p-3" style="max-height: 300px; overflow-y: auto;">
                            <div class="row align-items-center">
                                <!-- Foto -->
                                <div class="col-md-4 text-center mb-3 mb-md-0">
                                    <img src="<?= BASE ?>views/dist/img/userdefault.png" alt="Foto del paciente"
                                        class="img-fluid foto-cuadrada">
                                    <div class="nombre-foto"><span id="nombres-apellido"></span></div>
                                </div>

                                <!-- Datos -->
                                <div class="col-md-8">
                                    <div class="row">
                                        <!-- Columna izquierda -->
                                        <div class="col-sm-6">
                                            <div class="fila-dato">
                                                <div class="icono-campo text-info"><i class="fa-solid fa-id-card"></i>
                                                </div>
                                                <div class="label-campo">Cédula:</div>
                                                <div class="valor-campo"><span id="cedula"></span></div>
                                            </div>
                                            <div class="fila-dato">
                                                <div class="icono-campo text-success"><i class="fas fa-list"></i>
                                                </div>
                                                <div class="label-campo">H. Clinica:</div>
                                                <div class="valor-campo"><span id="id-historia"></span></div>
                                            </div>
                                            <div class="fila-dato">
                                                <div class="icono-campo text-success"><i
                                                        class="fa-solid fa-venus-mars"></i>
                                                </div>

                                                <div class="label-campo">Sexo:</div>

                                                <div class="valor-campo"><span id="sexo-tipo"></span></div>
                                            </div>
                                            <div class="fila-dato">

                                                <div class="icono-campo text-danger"> <i class="fa-solid fa-droplet">
                                                    </i>
                                                </div>
                                                <div class="label-campo">G. Sanguíneo:</div>
                                                <div class="valor-campo"></div>
                                            </div>

                                            <!--   <div class="fila-dato">
                                                <div class="icono-campo text-danger"><i
                                                        class="fa-solid fa-venus-mars"></i>
                                                </div>
                                                <div class="label-campo">Direccion:</div>
                                                <div class="valor-campo"><span id="direccion-resumen"></span></div>
                                            </div> -->
                                        </div>
                                        <!-- Columna derecha -->
                                        <div class="col-sm-6">
                                            <!--  -->
                                            <div class="fila-dato">
                                                <div class="icono-campo text-success"><i class="fa-solid fa-phone"></i>
                                                </div>
                                                <div class="label-campo">Teléfono:</div>
                                                <div class="valor-campo"><span id="resumen-tel"></span></div>
                                            </div>

                                            <div class="fila-dato">
                                                <div class="icono-campo text-primary"><i
                                                        class="fa-solid fa-cake-candles"></i>
                                                </div>

                                                <div class="label-campo">F. Nacimiento:</div>
                                                <div class="valor-campo"><span id="resumen-fechanac"></span> </div>

                                            </div>

                                            <div class="fila-dato">
                                                <div class="icono-campo text-success"><i
                                                        class="fa-solid fa-hourglass-half"></i>
                                                </div>

                                                <div class="label-campo">Edad:</div>
                                                <div class="valor-campo"> <span id="resumen-edad"></span> </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones (otro 50%) -->
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="row w-100">
                            <!-- Columna izquierda de botones -->
                            <div class="col-6 d-flex flex-column align-items-center justify-content-center">
                                <button class="btn btn-primary w-100 mb-2" disabled>Consulta Ginecologica</button>
                                <button class="btn btn-success w-100 mb-2" disabled>Consulta Obstetrica</button>
                                <button class="btn btn-warning w-100 mb-2" data-toggle="modal"
                                    data-target="#modal-interconsulta" data-backdrop="static"
                                    data-keyboard="false">Consulta Pediatrica</button>
                            </div>
                            <!-- Columna derecha de botones -->
                            <div class="col-6 d-flex flex-column align-items-center justify-content-center">
                                <button class="btn btn-danger w-100 mb-2" disabled>Consentimiento</button>
                                <button class="btn btn-info w-100 mb-2">Certificados Medicos</button>
                                <button class="btn btn-secondary w-100 mb-2">Guardar Atencion</button>
                            </div>
                        </div>
                    </div>


                </div>


                <div class="card-header d-flex p-0">

                    <ul class="nav nav-pills ml-auto p-2">



                        <li class="nav-item">
                            <a class="nav-link" href="#tab_8" data-toggle="tab">
                                <i class="fas fa-history" style="color: #dc3545;"></i> Examen Fisico
                            </a>
                        </li>




                </div>





                <div class="card-body">
                    <div class="tab-content">




                        <div class="tab-pane active" id="tab_8">
                            <div class="form-group row">

                                <div class="card-body">

                                    <div class="card-body">

                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label>Temperatura</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-temperature-high"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" id="h-temperatura"
                                                                    class="form-control" placeholder="ºC">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Peso</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-weight"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="number" id="h-peso" class="form-control"
                                                                    placeholder="Kg">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Talla</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-h-square"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="number" placeholder="1.50" id="h-talla"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Presion Arterial</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-heartbeat"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" id="h-presion-arterial"
                                                                    class="form-control" placeholder="/minuto">

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Pulso</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-stethoscope"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="number" id="h-pulso" class="form-control"
                                                                    placeholder="/minuto">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Frecuencia Respiratoria</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-lungs"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" id="h-frecuencia-respiratoria"
                                                                    class="form-control" placeholder="/minuto">
                                                            </div>
                                                        </div>


                                                        <div class="col-md-6">
                                                            <label>IMC</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-lungs"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="number" id="h-imc" class="form-control"
                                                                    placeholder="IMC" readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label>Saturacion de Oxigeno</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="fas fa-lungs"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="number" id="h-saturacion"
                                                                    class="form-control" placeholder="">
                                                            </div>
                                                        </div>


                                                    </div>

                                                    <button type="button" id="btn-guardar" class="btn btn-primary"><i
                                                            class="fas fa-save mr-2"></i>Guardar</button>


                                                </div>


                                            </div>

                                        </div>





                                    </div>







                                </div>

                            </div>
                        </div>








                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>













<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="<?= BASE ?>views/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/jszip/jszip.min.js"></script>
<script src="<?= BASE ?>views/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= BASE ?>views/plugins/moment/moment.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/peticionJWT.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/ingresarsignos.js?ver=1.1.1.12"></script>
<!-- <script src="<?= BASE ?>views/dist/js/scripts/atenderCitas_Odontograma.js"></script> -->

<script>
$('#toggleFicha').on('click', function() {
    $('.card-expandible').toggleClass('activa');
});
</script>



<script>
document.addEventListener('DOMContentLoaded', function() {
    const pacienteId = localStorage.getItem('paciente_id');
    const citaId = localStorage.getItem('citas_id');

    // Si no hay datos, no hacemos nada
    if (!pacienteId || !citaId) {
        console.warn('Faltan paciente_id o cita_id en localStorage');
        return;
    }

    const campos = [
        'motivo-consulta',
        'enfermedad-actual',
        'antecedentes',
        'ant-familiares',
        'examen-fisico',
        'plan',
        'alergias',
        'evolucion',

        'h-temperatura',
        'h-peso',
        'h-talla',
        'h-presion-arterial',
        'h-pulso',
        'h-frecuencia-respiratoria',
        'h-imc',
        'h-saturacion',
        'motivo-observacion',
        'motivo-recomendacion',

        'dia-descanso',
        'actividad-laboral',
        'entidad-trabajo',
        'direccion-trabajo',
        'observacion-certificado',

        'motivo-cabeza',
        'motivo-cuello',
        'motivo-pulmones',
        'motivo-corazon',
        'motivo-abdomen',
        'motivo-extremidades',
        'motivo-pp',
        'motivo-otros',



        //
    ];

    // Función para clave única por campo, paciente y cita
    const key = (campo) => `textarea_${campo}_p${pacienteId}_c${citaId}`;

    // Cargar datos desde localStorage si existen
    campos.forEach(id => {
        const textarea = document.getElementById(id);

        // 🔴 SI NO EXISTE, lo saltamos
        if (!textarea) return;

        const valorGuardado = localStorage.getItem(key(id));
        if (valorGuardado) {
            textarea.value = valorGuardado;
        }

        textarea.addEventListener('input', () => {
            localStorage.setItem(key(id), textarea.value);
        });
    });


    // Luego de cargar peso y talla, recalcular el IMC
    const peso = parseFloat(localStorage.getItem(key('h-peso'))) || 0;
    const talla = parseFloat(localStorage.getItem(key('h-talla'))) || 0;
    if (peso > 0 && talla > 0) {
        const imc = peso / (talla * talla);
        const inputIMC = document.getElementById('h-imc');
        if (inputIMC) {
            inputIMC.value = imc.toFixed(2);
        }
    }

    // Guardar peso y talla en localStorage mientras se escribe, y recalcular IMC
    $('#h-peso, #h-talla').on('input', function() {
        const pesoVal = parseFloat($('#h-peso').val()) || 0;
        const tallaVal = parseFloat($('#h-talla').val()) || 0;

        localStorage.setItem(key('h-peso'), pesoVal);
        localStorage.setItem(key('h-talla'), tallaVal);

        if (pesoVal > 0 && tallaVal > 0) {
            const imc = pesoVal / (tallaVal * tallaVal);
            $('#h-imc').val(imc.toFixed(2));
        }
    });

    // Exponer una función global para limpiar
    window.limpiarLocalStorageCita = function() {
        campos.forEach(id => {
            localStorage.removeItem(key(id));
        });
    };
});
</script>
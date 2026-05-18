<style>
#calendario {
    min-height: 700px;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 5px;
    background: #fff;

}




/* También elimina fondos de celdas de la última hora, que suelen ser las problemáticas */
.fc-timegrid-slot.fc-timegrid-slot-latest,
.fc-timegrid-slot-lane.fc-timegrid-slot-latest {
    background-color: transparent !important;
}

/* Opcional: controla el color de fondo general de las celdas */
.fc .fc-timegrid-slot {
    background-color: rgba(255, 255, 255, 0.69) !important;
}


/**aQUI VA PARA MODIFICAR EL SLOT DEÈNDIENDO DEL RANGO DE HORA  EL COLOR Q SE QEDA RECORSTADP */
/* Forzar a que el evento ocupe el 100% del slot de tiempo */
.fc-timegrid-event-harness {
    height: 25px !important;
    min-height: 25px !important;
}

.fc-timegrid-event {
    height: 100% !important;
    min-height: 100% !important;
    display: flex;

    white-space: normal;
    /* Permite que se vea todo el nombre */
    font-size: 15px;
    /* Ajusta si se corta texto */
}
</style>


<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <a class="btn btn-success" href="<?= BASE ?>examenes/ordenes">
                    <i class="fas fa-check mr-2"></i>
                    Ver ordenes pendientes</a>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-sm-6">

                <div style="display: flex; align-items: center;">

                    <div
                        style="width: 20px; height: 20px; background-color: green; margin-right: 5px; border: 1px solid #000;">
                    </div>
                    <span> Atendida</span>
                    <p style="margin-right: 5px;"> </p>

                    <div
                        style="width: 20px; height: 20px; background-color: yellow; margin-right: 5px; border: 1px solid #000;">
                    </div>
                    <span> Pendiente</span>
                    <p style="margin-right: 5px;"> </p>

                    <div
                        style="width: 20px; height: 20px; background-color: #00c4ff; margin-right: 5px; border: 1px solid #000;">
                    </div>
                    <span> Atendiendo</span>
                    <p style="margin-right: 5px;"> </p>
                    <div
                        style="width: 20px; height: 20px; background-color: red; margin-right: 5px; border: 1px solid #000;">
                    </div>
                    <span>Hora de Almuerzo</span>
                    <p style="margin-right: 5px;"> </p>
                </div>

            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Administrador</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-10">
                <div id="calendario"></div>
            </div>



            <div class="col-2">
                <!-- Aquí puedes agregar los inputs, botones, modal, etc -->
                <h4>Detalles de la cita</h4>
                <form id="form-cita">





                    <div class="form-group">
                        <i class="fas fa-user-md"></i>
                        <label>Seleccionar Doctor</label>
                        <!--   <input type="hidden" id="doctor-id"> -->
                        <select type="text" class="form-control form-control-sm" id="select-doctor-ver">
                            <option value="0">Seleccione un medico</option>
                        </select>
                    </div>

                    <div class="form-group d-none">



                        <select class="form-control form-control-sm" id="nuevo-cobertura" disabled required>
                            <option value="0">Seleccione la Cobertura</option>
                            <option value="1">IESS</option>
                            <option value="2">MSP</option>
                            <option value="3">ISSFA</option>
                            <option value="4">ISSPOL</option>

                        </select>




                        <input type="hidden" class="form-control form-control-sm  danger solo-letras" maxlength="150"
                            minlength="4" id="nuevo-responsable" value="Voluntario" name="nombres" required>

                    </div>

                    <div class="form-group">
                        <div>
                            <div class="card card-dark">
                                <div class="card-header">
                                    <h3 class="card-title">Servicios</h3>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="card-body">
                                            <div class="div" style="overflow: auto; max-height: 329px;">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 10px">#</th>
                                                            <th>Servicio</th>
                                                            <th>Precio</th>
                                                            <th>Acciones</th>
                                                            <th class="d-none">ID</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="items-servicios">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>



                            <div class="card-body">
                                <div class="row">
                                    <div class=" col-12">

                                        <div class="small-box bg-success">
                                            <div class="inner">
                                                <h3>$ <strong id="total-parcial">0.00</strong> <sup
                                                        style="font-size: 20px"></sup>
                                                </h3>

                                                <p>Total Parcial</p>
                                            </div>
                                            <div class="icon">
                                                <i class="fas fa-money-bill"></i>
                                            </div>
                                            <a class="small-box-footer">
                                                <i class="fas fa-money-bill"></i></a>
                                        </div>
                                    </div>

                                </div>

                                <div class=" col-12">

                                </div>
                            </div>

                        </div>
                    </div>



                </form>
            </div>
        </div>
    </div>

</div>
</div>




<!-- Modal -->

<!-- Modal Agendar Atención -->
<div class="modal fade" id="modalAgendarCita" tabindex="-1">
    <div class="modal-dialog modal-xl"> <!-- 🔥 más espacio -->
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h5 class="modal-title">Agendar Atención</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">
                <div class="row">

                    <!-- 🔵 IZQUIERDA (FORMULARIO) -->
                    <div class="col-md-6">

                        <!-- Fecha -->
                        <div class="form-group">
                            <label>Fecha y hora:</label>
                            <input type="text" id="fecha_hora" class="form-control" readonly>
                        </div>

                        <!-- Paciente -->
                        <div class="form-group mt-2">
                            <label>Paciente:</label>
                            <select class="form-control form-control-sm" id="cita-paciente">
                                <option value="0">Seleccione al Paciente</option>
                            </select>
                        </div>

                        <!-- Tipo -->
                        <div class="form-group mt-2">
                            <label>Tipo de Atención</label>
                            <select id="tipo_cita" class="form-control">
                                <option value="consulta">Consulta</option>
                                <option value="procedimiento">Procedimiento</option>
                            </select>
                        </div>

                        <!-- Número orden -->
                        <div class="form-group mt-2" id="div_numorden" style="display: none;">
                            <label>Numero de orden:</label>
                            <input type="text" id="nuevo-orden" class="form-control" readonly>
                        </div>

                        <!-- Procedimiento -->
                        <div class="form-group mt-2" id="div_procedimiento" style="display:none;">
                            <label>Tipo de Procedimiento</label>
                            <select class="form-control form-control-sm" id="nuevo-imagen">
                                <option value="0">Seleccione Imagen</option>
                            </select>

                            <button type="button" id="btn-agregar-pro" class="btn btn-primary mt-2">
                                <i class="fas fa-plus"></i> Agregar Procedimientos
                            </button>
                        </div>

                        <!-- Servicio -->
                        <div class="form-group mt-3" id="div_serv">
                            <label>Seleccione el Servicio</label>
                            <div style="display:flex; gap:10px;">
                                <select class="form-control form-control-sm" id="cita-servicio">
                                    <option value="0">Seleccione el Servicio</option>
                                </select>

                                <button type="button" id="btn-agregar" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- 🟢 DERECHA (TABLA) -->
                    <div class="col-md-6">
                        <div class="card card-dark">
                            <div class="card-header">
                                <h3 class="card-title">Procedimientos</h3>
                            </div>

                            <div class="card-body">
                                <div style="overflow:auto; max-height:350px;">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Procedimiento</th>
                                                <th>ID</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="items-procedimientos"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer">
                <button type="button" id="btnGuardarCita" class="btn btn-primary">
                    Guardar
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
            </div>

        </div>
    </div>
</div>


<!-- Modal Cancelar Cita -->
<div class="modal fade" id="modalCancelarCita" tabindex="-1" aria-labelledby="modalCancelarCitaLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCancelarCitaLabel">Cancelar Cita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p id="texto_cancelar"></p>
                <input type="hidden" id="cita_id_cancelar" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">No</button>

                <button type="button" class="btn btn-danger" id="btnConfirmarCancelar">Sí, cancelar</button>
            </div>
        </div>
    </div>
</div>




<!-- Modal Cancelar Orden -->
<div class="modal fade" id="modalCancelarOrden" tabindex="-1" aria-labelledby="modalCancelarOrdenLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCancelarOrdenLabel">Cancelar Orden</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p id="texto_cancelar_orden"></p>
                <input type="hidden" id="orden_id_cancelar" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">No</button>

                <button type="button" class="btn btn-danger" id="btnConfirmarCancelarOrden">Sí, cancelar</button>
            </div>
        </div>
    </div>
</div>

<!-- 
<script>
$(document).ready(function() {

    $('#tipo_cita').on('change', function() {

        if ($(this).val() === 'procedimiento') {

            $('#div_procedimiento').slideDown();
            $('#tipo_estudio_id').attr('required', true);

        } else {

            $('#div_procedimiento').slideUp();
            $('#tipo_estudio_id').removeAttr('required');
            $('#tipo_estudio_id').val('');

        }

    });

});
</script> -->


<script>
$(document).ready(function() {

    $('#tipo_cita').on('change', function() {

        const tipo = $(this).val();

        if (tipo === 'procedimiento') {

            $('#div_numorden').slideDown();
            $('#nuevo-orden').prop('required', true);
            $('#div_procedimiento').slideDown();
            $('#nuevo-imagen').prop('required', true);
            $('#div_serv').slideUp();



        } else {

            $('#div_procedimiento').slideUp();
            $('#div_serv').slideDown();

            $('#nuevo-imagen').prop('required', false);
            $('#nuevo-imagen').val('0');

            $('#div_numorden').slideUp();
            $('#nuevo-orden').prop('required', false);
            $('#nuevo-orde ').val('0');


        }

    });

});
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script src="<?= BASE ?>views/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/jszip/jszip.min.js"></script>
<script src="<?= BASE ?>views/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= BASE ?>views/plugins/moment/moment.min.js"></script>

<script src="<?= BASE ?>views/plugins/Toast/js/Toast.min.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/peticionJWT.js"></script>



<script src="<?= BASE ?>views/dist/js/scripts/mostrarHorarios.js?ver=1.1.1.4"></script>
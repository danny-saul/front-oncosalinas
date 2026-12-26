<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Medico </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Listar Consentimiento</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">


        <div class="card">
            <div class="card-header card-dark d-flex p-0">
                <h3 class="card-title p-3 card-dark">Detalle Interconsultas</h3>
                <ul class="nav nav-pills ml-auto p-2">
                    <li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab">Solicitud
                            Pendientes</a></li>

                </ul>
            </div>



            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <div class="div" style="overflow: auto;">
                            <table id="tabla-pendientes" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5px">#</th>

                                        <th>Cod Cita</th>
                                        <th>Cedula</th>
                                        <th>Paciente</th>
                                        <th>Medico</th>

                                        <th>Especialidad</th>
                                        <th>Fecha</th>



                                        <th>Imp. Consentimiento</th>
                                        <th>Editar</th>
                                    </tr>
                                </thead>
                                <tbody>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>
</div>






<div class="modal fade" id="modal-registrar-consentimiento" tabindex="-1" role="dialog"
    aria-labelledby="modalRegistrarConsentimientoLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">

        <div class="modal-content shadow-lg border-0">

            <!-- HEADER -->
            <div class="modal-header bg-primary">

                <h5 class="modal-title text-white" id="modalRegistrarCertificadoLabel">
                    <i class="fas fa-file-medical mr-2"></i>
                    CONSENTIMIENTO INFORMADO 
                </h5>

                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <!-- BODY -->
            <div class="modal-body">

                <div class="row">


                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Consentimiento informado para:
                        </label>

                        <input type="text"
                            class="form-control"
                           
                            id="c-informadopara"
                            required>
                    </div>


                       <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Servicio:
                        </label>

                        <input type="text"
                            class="form-control"
                           
                            id="c-servicio"
                            required>
                    </div>

                    
                    <!-- TIPO CONTINGENCIA -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Diagnostico CIE-10
                        </label>

                        <select class="form-control" id="c-diagnostico">
                            <option value="0">Seleccione el diagnostico</option>
                        
                        </select>
                    </div>

                    <!-- DIAS REPOSO -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Nombre del procedimiento recomendado
                        </label>

                        <input type="text"
                            class="form-control"
                            id="c-procedimiento"
                            required>
                    </div>

                    <!-- ACTIVIDAD -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            En que consiste:
                        </label>

                        <input type="text"
                            class="form-control"
                 
                            id="c-consiste"
                            required>
                    </div>

                    <!-- EMPRESA -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                           Como se realiza:
                        </label>

                        <input type="text"
                            class="form-control"
                            id="c-realiza"
                            required>
                    </div>

                         <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                           Grafico
                        </label>

                        <input type="file"
                            class="form-control"
                            id="c-grafico"
                            required>
                    </div>

                    <!-- DIRECCION -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Duracion estimada de la intervencion:
                        </label>

                        <input type="text"
                            class="form-control"
                           
                            id="c-duracion"
                            required>
                    </div>

                    <!-- AISLAMIENTO -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Beneficios del procedimiento:
                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-beneficios"
                            required>
                    </div>

                        <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Riesgos frecuentes (Pocos graves):
                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-riesgosfrecuentes"
                            required>
                    </div>

                       <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Riesgos poco frecuentes (graves):
                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-riesgosgraves"
                            required>
                    </div>


                     <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                              DE EXISTIR, ESCRIBA LOS RIESGOS ESPECÍFICOS 
                              RELACIONADOS CON EL PACIENTE
                               (edad, estado de salud, creencias, valores, etc):

                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-riesgosespecificos"
                            required>
                    </div>


                     <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                              Alternativas al procedimiento

                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-alternativas"
                            required>
                    </div>

                       <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                              Descripcion del manejo posterior al procedimiento

                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-descripcion"
                            required>
                    </div>


                        <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                              Consecuencias posibles si no se reliza el procedimiento 
                        </label>

                          <input type="text"
                            class="form-control"
                           
                            id="c-consecuencia"
                            required>
                    </div>

              

                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer bg-light">

                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>
                    Cerrar
                </button>

                <button type="button" class="btn btn-primary" id="guardar-consentimiento">
                    <i class="fas fa-save mr-1"></i>
                    Guardar Consentimiento 
                </button>

            </div>

        </div>

    </div>

</div>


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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/listarConsentimiento.js?ver=1.1.1.2"></script>



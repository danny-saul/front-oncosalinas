<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Medico </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Listar Interconsultas</li>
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



                                        <th>Form. 007</th>
                                        <th>Ctra REf</th>
                                        <th>Informar</th>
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






<!-- Modal para seleccionar tratamiento -->
<div class="modal fade" id="modal-interconsulta-respuesta" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">RESPUESTA  DE INTERCONSULTA</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
               
                    
                <input type="hidden" id="editar-soli-id" name="">
                    <div class="row">


                        <div class="col-md-6">
                           

                            <div class="form-group">
                                <label for="observacionesTextarea">Cuadro clinico de Interconsulta</label>
                                <textarea id="cuadroclinico-interconsulta-respuesta" class="form-control" rows="4"></textarea>
                            </div>

                               <div class="form-group">
                                <label for="observacionesTextarea">Resumen del Criterio Clinico </label>
                                <textarea id="resumen-interconsulta-respuesta" class="form-control" rows="4"></textarea>
                            </div>


                        </div>


                        <div class="col-md-6">


                            <div class="form-group">
                                <label for="observacionesTextarea">Plan de Diagnostico Propuesto</label>
                                <textarea id="plan-interconsulta-respuesta" class="form-control" rows="4"></textarea>
                            </div>





                            <div class="form-group">
                                <label for="observacionesTextarea">Plan terapautico propuesto</label>
                                <textarea id="planterapeutico-interconsulta-respuesta" class="form-control" rows="4"></textarea>
                            </div>

                        </div>

                    </div>

                  

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>DIAGNOSTICOS</label>
                                <div class="d-flex align-items-center">
                                    <input type="hidden" id="cantidad" value="1">
                                    <select class="form-control-sm" id="interconsulta-diagnostico1-respuesta" style="width: 75%;"
                                        aria-hidden="true">
                                        <!-- Options for select -->
                                    </select>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Tipo Diagnostico</th>
                                                <th>Diagnostico</th>

                                                <th>Eliminar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabla-diagnostico1-interconsulta-respuesta">


                                        </tbody>
                                    </table>
                                </div>

                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>SELECCIONE EL TIPO DE DIAGNOSTICO</label>
                                <div class="d-flex align-items-center">
                                    <select class="form-control-sm" id="tipo_diagnostico_interconsulta_respuesta" style="width: 75%;"
                                        aria-hidden="true">
                                        <option value="0">Seleccione el tipo de diagnostico</option>

                                    </select>
                                    <button id="btn-agregar-diagnosticos-definitivos-interconsulta-respuesta" class="btn btn-primary ml-2"><i
                                            class="fas fa-plus mr-2"></i> Agregar</button>
                                </div>
                            </div>

                        </div>
                    </div>


                     <button type="button" id="btn-guardar-interconsulta-respuesta" class="btn btn-primary">Guardar Solicitud</button> 
              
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

<script src="<?= BASE ?>views/dist/js/scripts/listarInterconsultas.js?ver=1.1.1.2"></script>



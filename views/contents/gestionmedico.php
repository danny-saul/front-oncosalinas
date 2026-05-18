<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Medico </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Listar Medicos</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header card-dark d-flex p-0">
                <h3 class="card-title p-3 card-dark">Listar Medicos</h3>
                <ul class="nav nav-pills ml-auto p-2">
                    <li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab">Medicos
                        </a></li>

                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <div class="div" style="overflow: auto;">
                            <table id="tabla-medicos" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5px">#</th>

                                        <th># Cedula </th>
                                        <th>Apellidos</th>
                                        <th>Nombres</th>
                                        <th>Telefono</th>
                                        <th>Direccion</th>
                                        <th>Especialidad</th>
                                        <th>Registro Senescyt</th>
                                        <th>Registro Access</th>
                                        <th>Acciones</th>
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


<!-- Modal de editar -->
<div class="modal fade" id="modal-editar-doctor">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h4 class="modal-title">Editar Doctor</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="contanier-fluid">
                    <form id="actualizar-doctor" method="POST">
                        <div class="row ">
                            <div class="col-12 col-md-4 form-group">
                                <input type="hidden" id="e-d-persona-id">
                                <input type="hidden" id="e-d-doctor-id">
                                <input type="hidden" id="e-d-especialidad-id">


                            </div>





                        </div>


                        <div class="row">

                            <label for="persona-nombres" class="col-sm-4 col-form-label">Cedula
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="150" minlength="4" id="e-d-cedula" readOnly name="nombres">
                            </div>

                            <label for="persona-nombres" class="col-sm-4 col-form-label">Nombres
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="150" minlength="3" id="e-d-nombre" name="nombres">
                            </div>

                            <label for="persona-nombres" class="col-sm-4 col-form-label">Apellidos
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="150" minlength="3" id="e-d-apellido" name="nombres">
                            </div>

                            <label for="persona-nombres" class="col-sm-4 col-form-label">Telefono
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="10" minlength="10" id="e-d-telefono" name="nombres">
                            </div>


                            <label for="persona-nombres" class="col-sm-4 col-form-label">Direccion
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="10" minlength="4" id="e-d-direccion" name="nombres">
                            </div>







                            <label for="persona-nombres" class="col-sm-4 col-form-label ">Especialidad</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" style="width: 500px;" id="e-nuevo-especialidad" required>

                                </select>
                            </div>



                            <label for="persona-nombres" class="col-sm-4 col-form-label">Registro Senescyt
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="150" minlength="4" id="e-nuevo-senescyt" name="nombres">
                            </div>



                            <label for="persona-nombres" class="col-sm-4 col-form-label">Registro Access
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm  danger  solo-texto"
                                    maxlength="150" minlength="4" id="e-nuevo-access" name="nombres">
                            </div>


                        </div>
                        <br>

                        <div class="form-group">
                            <label for="img-usuario-sello">Subir Sello</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="img" id="e-img-sello"
                                        class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label"
                                        for="exampleInputFile">Subir
                                        Archivo</label>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text">Subir</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="row">
                                <div class="col-12">

                                </div>
                            </div>


                        </div>
                    </form>

                    <div class="row">
                        <div class="col-12 form-group text-right">
                            <button class="btn btn-primary" id="btn-d-update" type="button">
                                <i class="fas fa-save mr-2"></i>Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between"> </div>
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

<script src="<?= BASE ?>views/dist/js/scripts/listarmedicos.js?ver=1.1.1.2"></script>


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




</body>

</html>
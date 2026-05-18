<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Registar Servicios</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Registrar Servicios</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Nuevo Servicio</h3>
                    </div>


                    <form id="nuevo-servicio" method="POST">
                        <div class="card-body">
                            <div class="row ">

                                <div class="col-12  form-group">
                                    <label for="">Ingrese el nombre del servicio</label>
                                    <input id="new-servicio-nombre" type="text" name="servicio" class="form-control"
                                        maxlength="200" minlength="3">
                                </div>


                                
                                <div class="col-12  form-group">
                                    <label for="">Ingrese el precio del servicio</label>
                                    <input id="new-servicio-precio" type="number" name="precio" class="form-control"
                                        maxlength="200" minlength="3">
                                </div>

                            </div>



                            <div class="row">
                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit"><i
                                            class="fas fa-save mr-2"></i>Guardar</button>
                                </div>
                            </div>

                        </div>



                    </form>
                </div>

            </div>

            <div class="col-md-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Listar Servicio</h3>
                    </div>

                    <div class="card-body">
                        <div class="div" style="overflow: auto;">
                            <table id="tabla-servicio" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Nombre Servicio</th>
                                        <th>Precio</th>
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


<!-- MODAL EDITAR  Categoria-->
<div class="modal fade" id="modal-editar-servicio">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h4 class="modal-title">Editar Servicio</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="contanier-fluid">
                    <form id="actualizar-servicio" method="POST">
                        <div class="row ">
                        
                            <div class="col-12 col-md-6 form-group">
                                <input type="hidden" id="editar-servicio-id">
                                <label for="">Nombre Servicio</label>
                                <input id="editar-nombre-servicio" type="text" name="nombre" class="form-control">
                            </div>

                              <div class="col-12 col-md-6 form-group">
                        
                                <label for="">Precio Servicio</label>
                                <input id="editar-precio-servicio" type="number" name="precio" class="form-control">
                            </div>
                        </div>
                
                    </form>
                    <div class="row">
                        <div class="col-12 form-group text-right">
                            <button class="btn btn-primary" id="btn-update-servicio" type="button">
                                <i class="fas fa-save mr-2"></i>Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between"> </div>
        </div>
    </div>
</div>


<script src="<?=BASE?>views/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?=BASE?>views/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?=BASE?>views/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=BASE?>views/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?=BASE?>views/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?=BASE?>views/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?=BASE?>views/plugins/jszip/jszip.min.js"></script>
<script src="<?=BASE?>views/plugins/pdfmake/pdfmake.min.js"></script>

<script src="<?=BASE?>views/plugins/Toast/js/Toast.min.js"></script>
<script src="<?=BASE?>views/dist/js/scripts/registrarServicio.js?ver=1.1.1.7"></script>
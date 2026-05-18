<style>
    .text-wrap {
        white-space: normal !important;
        word-wrap: break-word !important;
        word-break: break-word !important;
    }
</style>

<!-- Encabezado reducido -->
<div class="content-header py-2 mb-2">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h4 class="m-0">Nueva Venta</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right bg-white px-2 py-1 m-0">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Nueva Venta</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Contenido -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- Cliente -->
                <div class="mb-3 p-3 border rounded">
                    <h6 class="mb-2">Buscar Cliente</h6>
                    <div class="row align-items-end">
                        <div class="col-12 col-md-3">
                            <button data-toggle="modal" data-target="#modal-ver-clientes" data-backdrop="static"
                                data-keyboard="false" class="btn btn-primary btn-block">
                                Buscar Cliente
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Producto -->
                <div class="card shadow-sm border rounded p-3 mb-3">
                    <div class="card-header bg-light border-bottom mb-3">
                        <h5 class="mb-0 text-dark">
                            <i class="fas fa-box-open mr-2 text-secondary"></i> Selección de Producto
                        </h5>
                    </div>

                    <div class="row">
                        <!-- Columna izquierda: botón + imagen -->
                        <div class="col-md-5 border-right">
                            <!-- Botón -->
                            <div class="form-group">
                                <button data-toggle="modal" data-target="#modal-ver-producto" data-backdrop="static"
                                    data-keyboard="false" class="btn btn-secondary btn-sm btn-block">
                                    <i class="fas fa-search"></i> Buscar Producto
                                </button>
                            </div>

                            <!-- Imagen del producto -->
                            <div class="text-center mt-4">
                                <img id="imagen-producto" src="<?= BASE ?>views/dist/img/CORSANO.png"
                                    alt="Imagen del producto" class="" style="max-width: 80%; height: auto;">

                            </div>
                        </div>

                        <!-- Columna derecha: campos del producto -->
                        <div class="col-md-7">
                            <fieldset class="border p-2">
                                <legend class="w-auto font-weight-bold small text-primary">Datos del Producto</legend>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label>Nombre Producto</label>
                                        <input type="hidden" id="producto-id">
                                        <input type="text" class="form-control form-control-sm" id="producto-nombres"
                                            readonly>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label>Descripción</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="descripcion-producto" readonly>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>Stock</label>
                                        <input type="text" class="form-control form-control-sm" id="producto-stock"
                                            readonly>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label>Cantidad</label>
                                        <input id="producto-cantidad" type="text"
                                            class="form-control form-control-sm solo-numeros">
                                    </div>

                                    <div class="col-md-6 mb-2 d-none">
                                        <label>Lleva IVA</label>
                                        <input id="producto-llevaiva" type="text" disabled
                                            class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-6 mb-2 d-none">
                                        <label>Tipo IVA</label>
                                        <input id="producto-tipoiva" type="text" disabled
                                            class="form-control form-control-sm">
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>Precio Compra</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="preciocompra-producto" readonly>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label>Precio Venta</label>
                                        <input id="precioventa-producto" type="text"
                                            class="form-control form-control-sm" readonly>
                                    </div>
                                </div>
                            </fieldset>

                            <div class="mt-3">
                                <button type="button" id="agregar-producto"
                                    class="btn btn-success btn-sm btn-block shadow-sm">
                                    <i class="fas fa-plus"></i> Agregar Producto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Detalles de venta -->
                <div class="invoice p-3 mb-2 border rounded" id="imprimir-venta">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-2">
                                <i class="fas fa-globe"></i> <?= NOMBRE_EMPRESA ?>
                                <small class="float-right" id="num-consulta">N° Venta:</small><br>
                                <small class="float-right" id="fecha-o"><?= date('d-m-Y') ?></small>
                            </h5>
                        </div>
                    </div>

                    <div class="row invoice-info mb-3">
                        <div class="col-sm-4">
                            <address>
                                <input type="hidden" id="cliente-id">
                                Nombre: <strong id="nombres-apellidos"></strong><br>
                                Cédula: <strong id="cedula"></strong><br>
                                Teléfono: <strong id="telefono"></strong><br>
                                Dirección: <strong id="direccion"></strong><br>
                            </address>
                        </div>
                        <div class="col-sm-4"></div>
                        <div class="col-sm-4">
                            <b>Código:</b> <span id="orden-codigo"></span><br>
                            <b>Orden ID:</b> <span id="orden-id"></span><br>
                            <b>Fecha:</b> <span id="orden-fecha"></span><br>
                            <b>Usuario:</b> <span id="usuario-nombre"></span><br>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12 table-responsive">
                            <table class="table table-striped table-bordered table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Cantidad</th>
                                        <th>Producto</th>
                                        <th>Descripción</th>
                                        <th>Precio</th>
                                        <th>Total</th>
                                        <th>Editar</th>
                                        <th>Eliminar</th>
                                        <th style="display:none;">Id</th>
                                        <th style="display:none;">Orden Reservación</th>
                                        <th style="display:none;">Reservación ID</th>
                                        <th>Descuento</th>
                                        <th>Tarifa</th>
                                        <th>Lleva iva</th>
                                        <th>IVA</th>
                                    </tr>
                                </thead>
                                <tbody id="productos-agregados"></tbody>
                            </table>
                        </div>
                    </div>


                    <div class="row">
                        <!-- Forma de pago -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="forma_pago" class="form-label">Forma de Pago</label>
                                <select id="forma-pago" class="form-control form-control-sm">
                                    <option value="01">01 - Sin utilización del sistema financiero</option>
                                    <option value="15">15 - Compensación de deudas</option>
                                    <option value="16">16 - Tarjeta de débito</option>
                                    <option value="17">17 - Dinero electrónico</option>
                                    <option value="18">18 - Tarjeta prepago</option>
                                    <option value="19">19 - Tarjeta de crédito</option>
                                    <option value="20">20 - Otros con utilización del sistema financiero</option>
                                    <option value="21">21 - Endoso de títulos</option>
                                </select>
                            </div>
                        </div>

                        <!-- Totales -->
                        <div class="col-md-6">
                            <table class="table table-sm table-bordered" style="font-size: 14px;">
                                <tbody>
                                    <tr>
                                        <th style="width:60%">Subtotal sin impuestos:</th>
                                        <td id="subtotal-sin-impuestos">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal 15%:</th>
                                        <td id="subtotal-15">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal 5%:</th>
                                        <td id="subtotal-5">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal tarifa especial:</th>
                                        <td id="subtotal-especial">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal 0%:</th>
                                        <td id="subtotal-0">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal no objeto de IVA:</th>
                                        <td id="subtotal-no-objeto">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal exento de IVA:</th>
                                        <td id="subtotal-excento">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Total descuento:</th>
                                        <td id="orden-descuento">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>IVA 15%:</th>
                                        <td id="iva-15">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>IVA 5%:</th>
                                        <td id="iva-especial">$0.00</td>
                                    </tr>
                                    <tr class="font-weight-bold bg-light">
                                        <th>Total a pagar:</th>
                                        <td id="orden-total" class="text-success">$0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>



                    <!-- Totales -->
                    <!--       <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-sm table-bordered" style="font-size: 14px;">
                                <tbody>
                                    <tr>
                                        <th style="width:60%">Subtotal sin impuestos:</th>
                                        <td id="subtotal-sin-impuestos">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal 15%:</th>
                                        <td id="subtotal-15">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal 5%:</th>
                                        <td id="subtotal-5">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal tarifa especial:</th>
                                        <td id="subtotal-especial">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal 0%:</th>
                                        <td id="subtotal-0">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal no objeto de IVA:</th>
                                        <td id="subtotal-no-objeto">$0.00</td>
                                    </tr>

                                    <tr>
                                        <th>Subtotal excento de IVA:</th>
                                        <td id="subtotal-excento">$0.00</td>
                                    </tr>


                                    <tr>
                                        <th>Total descuento:</th>
                                        <td id="orden-descuento">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>IVA 15%:</th>
                                        <td id="iva-15">$0.00</td>
                                    </tr>
                                    <tr>
                                        <th>IVA 5%:</th>
                                        <td id="iva-especial">$0.00</td>
                                    </tr>
                                    <tr class="font-weight-bold bg-light">
                                        <th>Total a pagar:</th>
                                        <td id="orden-total" class="text-success">$0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
 -->


                </div>
                <!--    <div class="col-md-4">
                    <label for="forma_pago" class="form-label">Forma de Pago</label>
                    <select id="forma-pago" class="form-control form-control-sm">
                        <option value="01">01 - Sin utilización del sistema financiero</option>
                        <option value="15">15 - Compensación de deudas</option>
                        <option value="16">16 - Tarjeta de débito</option>
                        <option value="17">17 - Dinero electrónico</option>
                        <option value="18">18 - Tarjeta prepago</option>
                        <option value="19">19 - Tarjeta de crédito</option>
                        <option value="20">20 - Otros con utilización del sistema financiero</option>
                        <option value="21">21 - Endoso de títulos</option>
                    </select>
                </div>
 -->

                <!-- Botón Guardar -->
                <div class="row no-print mb-4">
                    <div class="col-12 text-right">
                        <button id="guardar-venta" class="btn btn-primary btn-lg">
                            <i class="far fa-credit-card"></i> Guardar Venta
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modales y scripts se mantienen igual -->


</div>



<!-- Modales -->
<div class="modal fade" id="modal-ver-producto">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h4 class="modal-title">Productos - Repuestos</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="">Buscar Producto</label>
                            <input id="buscar-prod" type="text" class="form-control"
                                placeholder="Ingrese código o nombre de un Producto">
                        </div>
                    </div>
                </div>
                <div class="row" style="height: 300px !important; overflow: auto;">
                    <div class="col-12">
                        <div class="tabla-buscar-producto">
                            <table class="table table-hover ">
                                <thead>
                                    <tr>
                                        <th style="width: 20px;">#</th>
                                        <th class="d-none">Imagen</th>
                                        <th style="width: 25px;">Código</th>
                                        <th style="width: 25px;" class="text-wrap">Categoría</th>
                                        <th class="text-wrap" style="max-width: 10px;">Nombre</th>
                                        <th class="text-wrap d-none" style="max-width: 60%;">Descrip.</th>
                                        <th>Stock</th>
                                        <th style="max-width: 15px;">P. de venta</th>
                                        <th class="d-none">Tipo IVA</th>
                                        <th class="d-none">IVA</th>
                                        <th>OK</th>
                                    </tr>
                                </thead>
                                <tbody id="producto-body">
                                    <!-- Aquí se agregan los productos dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <!-- Opcional: botones de cerrar o guardar -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<!-- Modales -->
<div class="modal fade" id="modal-ver-clientes">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h4 class="modal-title">Listar Clientes</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="row" style="max-height: 425px; overflow-y: auto;">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table id="tabla-listar-clientes" class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Cédula</th>
                                        <th>Nombres</th>
                                        <th>Teléfono</th>
                                        <th>Dirección</th>
                                        <th>Seleccionar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Aquí se insertan las filas dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <!-- Botones si necesitas -->
            </div>
        </div>
    </div>
</div>


<script src="<?= BASE ?>views/plugins/validacion/jquery.validate.js"></script>
<script src="<?= BASE ?>views/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= BASE ?>views/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= BASE ?>views/plugins/jszip/jszip.min.js"></script>
<script src="<?= BASE ?>views/plugins/html2pdf/html2pdf.bundle.js"></script>
<script src="<?= BASE ?>views/plugins/pdfmake/pdfmake.min.js"></script>

<script src="<?= BASE ?>views/plugins/Toast/js/Toast.min.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/peticionJWT.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/registro_nuevaVenta.js"></script>
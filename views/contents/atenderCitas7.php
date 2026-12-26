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









                <!-- 
                <div class="ficha-paciente mb-4">
                    <div class="row align-items-center">
                    
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <img src="<?= BASE ?>views/dist/img/userdefault.png" alt="Foto del paciente"
                                class="img-fluid foto-cuadrada">


                            <div class="nombre-foto"><span id="nombres-apellido"></span></div>
                        </div>
 
                        <div class="col-md-9">
                            <div class="row-cols-datos">
                     
                                <div class="col-sm-6">

                                    <div class="fila-dato">
                                        <div class="icono-campo text-info"><i class="fa-solid fa-id-card"></i></div>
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
                                        <div class="icono-campo text-success"><i class="fa-solid fa-venus-mars"></i>
                                        </div>

                                        <div class="label-campo">Sexo:</div>

                                        <div class="valor-campo"><span id="sexo-tipo"></span></div>
                                    </div>


                                    <div class="fila-dato">
                                        <div class="icono-campo text-danger"><i class="fa-solid fa-venus-mars"></i>
                                        </div>
                                        <div class="label-campo">Direccion:</div>
                                        <div class="valor-campo"><span id="direccion-resumen"></span></div>
                                    </div>


                                </div>

                       
                                <div class="col-sm-6">




                                    <div class="fila-dato">

                                        <div class="icono-campo text-danger"> <i class="fa-solid fa-droplet"> </i>
                                        </div>
                                        <div class="label-campo">G. Sanguíneo:</div>
                                        <div class="valor-campo"></div>
                                    </div>
                                    <div class="fila-dato">
                                        <div class="icono-campo text-success"><i class="fa-solid fa-phone"></i></div>
                                        <div class="label-campo">Teléfono:</div>
                                        <div class="valor-campo"><span id="resumen-tel"></span></div>
                                    </div>

                                    <div class="fila-dato">
                                        <div class="icono-campo text-primary"><i class="fa-solid fa-cake-candles"></i>
                                        </div>

                                        <div class="label-campo">F. Nacimiento:</div>
                                        <div class="valor-campo"><span id="resumen-fechanac"></span> </div>

                                    </div>

                                    <div class="fila-dato">
                                        <div class="icono-campo text-success"><i class="fa-solid fa-hourglass-half"></i>
                                        </div>

                                        <div class="label-campo">Edad:</div>
                                        <div class="valor-campo"> <span id="resumen-edad"></span> </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
 -->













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
                    <div class="col-md-12 d-flex align-items-center">
                        <div class="row w-100">
                            <!-- Columna izquierda de botones -->
                            <div class="col-6 d-flex flex-column align-items-center justify-content-center" >
                            <!--     <button class="btn btn-primary w-100 mb-2" disabled>Consulta Ginecologica</button>
                                <button class="btn btn-secondary w-100 mb-2" disabled>Consulta Obstetrica</button>
                                <button class="btn btn-info w-100 mb-2" disabled data-toggle="modal"
                                    data-target="#modal-interconsulta" data-backdrop="static"
                                    data-keyboard="false">Consulta Pediatrica</button> -->
                            </div>
                            <!-- Columna derecha de botones -->
                            <div class="col-6 d-flex flex-column align-items-center justify-content-center" style="margin-top: -197px;">
                                <button  id="btn-certificado" class="btn btn-warning w-100 mb-2" data-toggle="modal"
                                    data-target="#modal-registrar-certificado" data-backdrop="static"
                                    data-keyboard="false">Certificados Medicos</button>
                                 <button id="btn-consentimiento" data-toggle="modal"
                                    data-target="#modal-registrar-consentimiento" data-backdrop="static"
                                    data-keyboard="false"  class="btn btn-info w-100 mb-2" >Consentimiento Informado</button> 
                                <button class="btn btn-success w-100 mb-2" id="btn-guardar">Guardar Atencion</button>
                            </div>
                        </div>
                    </div>


                </div>


                <div class="card-header d-flex p-0">

                    <ul class="nav nav-pills ml-auto p-2">
                        <li class="nav-item">
                            <a class="nav-link active" href="#tab_6" data-toggle="tab">
                                <i class="fas fa-user text-primary"></i> Consultas Anteriores
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#tab_11" data-toggle="tab">
                                <i class="fas fa-pencil" style="color: #343a40;"></i> Estudios Realizados
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tab_5" data-toggle="tab">
                                <i class="fas fa-lungs-virus text-success"></i> Antecedentes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tab_8" data-toggle="tab">
                                <i class="fas fa-history" style="color: #dc3545;"></i> Examen Fisico
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" href="#tab_1" data-toggle="tab">
                                <i class="fas fa-file-medical" style="color: #6f42c1;"></i> Motivo de Consulta
                            </a>
                        </li>

                        <li class="nav-item" id="tcie">
                            <a class="nav-link" href="#tab_14" data-toggle="tab">
                                <i class="fas fa-pencil" style="color: #46122c;"></i> CIE-10
                            </a>
                        </li>

                        <li class="nav-item" id="treceta">
                            <a class="nav-link" href="#tab_2" data-toggle="tab">
                                <i class="fas fa-prescription" style="color: #17a2b8;"></i> Receta
                            </a>
                        </li>



                        <li class="nav-item" id="timagenes">
                            <a class="nav-link" href="#tab_4" data-toggle="tab">
                                <i class="fas fa-images" style="color: #fd7e14;"></i> Orden Imagenes
                            </a>
                        </li>

                        <li class="nav-item" id="tlaboratorio">
                            <a class="nav-link" href="#tab_9" data-toggle="tab">
                                <i class="fas fa-microscope" style="color: #343a40;"></i> Orden Laboratorio
                            </a>
                        </li>

                      <!--   <li class="nav-item" id="tcertificado">
                            <a class="nav-link" href="#tab_3" data-toggle="tab">
                                <i class="fas fa-file" style="color: #dc3545;"></i> Certificados Medicos
                            </a>
                        </li> -->


                </div>





                <div class="card-body">
                    <div class="tab-content">

                        <div class="tab-pane" id="tab_5">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">

                                        <div class="row">


                                            <div class="col-12">
                                                <div class="card card-primary card-outline card-tabs">
                                                    <div class="card-header p-0 pt-1 border-bottom-0">
                                                        <ul class="nav nav-tabs" id="custom-tabs-three-tab"
                                                            role="tablist">
                                                            <li class="nav-item">
                                                                <a class="nav-link active"
                                                                    id="custom-tabs-three-home-tab" data-toggle="pill"
                                                                    href="#custom-tabs-three-home" role="tab"
                                                                    aria-controls="custom-tabs-three-home"
                                                                    aria-selected="true">PERSONALES</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" id="custom-tabs-three-profile-tab"
                                                                    data-toggle="pill" href="#custom-tabs-three-profile"
                                                                    role="tab" aria-controls="custom-tabs-three-profile"
                                                                    aria-selected="false">FAMILIARES</a>
                                                            </li>
                                                            <li class="nav-item d-none">
                                                                <a class="nav-link" id="custom-tabs-three-messages-tab"
                                                                    data-toggle="pill"
                                                                    href="#custom-tabs-three-messages" role="tab"
                                                                    aria-controls="custom-tabs-three-messages"
                                                                    aria-selected="false">ANDROLOGICOS</a>
                                                            </li>
                                                            <li class="nav-item d-none">
                                                                <a class="nav-link" id="custom-tabs-three-settings-tab"
                                                                    data-toggle="pill"
                                                                    href="#custom-tabs-three-settings" role="tab"
                                                                    aria-controls="custom-tabs-three-settings"
                                                                    aria-selected="false">VACUNACION</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="tab-content" id="custom-tabs-three-tabContent">
                                                            <div class="tab-pane fade active show"
                                                                id="custom-tabs-three-home" role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-home-tab">


                                                                <div class="card-body">

                                                                    <div class="card-body">
                                                                        <div class="row">

                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>SELECCIONE EL ANTECEDENTE
                                                                                    </label>
                                                                                    <div class="col-12">
                                                                                        <div id="accordion">



                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <label>ANTECEDENTES REGISTRADOS
                                                                                </label>
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="col-12 table-responsive">
                                                                                        <table id="tabla-diagnos"
                                                                                            class="table table-bordered">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>Fecha</th>
                                                                                                    <th>Antecedente</th>
                                                                                                    <th>Grupo</th>
                                                                                                    <th>Observacion</th>
                                                                                                    <th>Eliminar</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody id="body-diagnos">


                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>

                                                                                </div>

                                                                                <div class="d-flex justify-content-end">

                                                                                    <button type="button"
                                                                                        id="guardar-antecedente-paciente"
                                                                                        class="btn btn-primary"><i
                                                                                            class="fas fa-save mr-2 "></i>Guardar</button>
                                                                                </div>

                                                                            </div>

                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <label>ANTECEDENTES REGISTRADOS
                                                                                </label>
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="col-12 table-responsive">
                                                                                        <table
                                                                                            id="tabla-paciente-diagnosticos"
                                                                                            class="table table-bordered">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>#</th>
                                                                                                    <th>Fecha</th>
                                                                                                    <th>Antecedente</th>
                                                                                                    <th>Grupo</th>
                                                                                                    <th>Observacion</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody id="">


                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>

                                                                                </div>



                                                                            </div>
                                                                        </div>




                                                                    </div>



                                                                </div>


                                                            </div>
                                                            <div class="tab-pane fade" id="custom-tabs-three-profile"
                                                                role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-profile-tab">


                                                                <div class="card-body">

                                                                    <div class="card-body">
                                                                        <div class="row">

                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>SELECCIONE EL ANTECEDENTE
                                                                                    </label>
                                                                                    <div class="col-12">
                                                                                        <div id="accordion_familiares">



                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <label>ANTECEDENTES REGISTRADOS
                                                                                </label>
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="col-12 table-responsive">
                                                                                        <table
                                                                                            id="tabla-diagnosticos-familiares"
                                                                                            class="table table-bordered">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>Fecha</th>
                                                                                                    <th>Antecedente</th>
                                                                                                    <th>Grupo</th>
                                                                                                    <th>Observacion</th>
                                                                                                    <th>Eliminar</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody
                                                                                                id="body-diagnosticos-familiares">


                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>

                                                                                </div>

                                                                                <div class="d-flex justify-content-end">

                                                                                    <button type="button"
                                                                                        id="guardar-antecedente-familiar"
                                                                                        class="btn btn-primary"><i
                                                                                            class="fas fa-save mr-2 "></i>Guardar</button>
                                                                                </div>

                                                                            </div>

                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <label>ANTECEDENTES REGISTRADOS
                                                                                </label>
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="col-12 table-responsive">
                                                                                        <table
                                                                                            id="tabla-familiar-diagnosticos"
                                                                                            class="table table-bordered">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>#</th>
                                                                                                    <th>Fecha</th>
                                                                                                    <th>Antecedente</th>
                                                                                                    <th>Grupo</th>
                                                                                                    <th>Observacion</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody id="">


                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>

                                                                                </div>



                                                                            </div>
                                                                        </div>




                                                                    </div>



                                                                </div>



                                                            </div>
                                                            <div class="tab-pane fade" id="custom-tabs-three-messages"
                                                                role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-messages-tab">



                                                            </div>
                                                            <div class="tab-pane fade" id="custom-tabs-three-settings"
                                                                role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-settings-tab">




                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </section>




                            </div>
                        </div>



                        <div class="tab-pane " id="tab_1">

                            <!-- /.card-header -->
                            <div class="card-body">

                                <div class="row invoice-info">
                                    <div class="col-sm-4 invoice-col">

                                        <!--         <address>
                                            <input type="hidden" name="" id="citas-id">
                                            <input type="hidden" name="" id="paciente-id">
                                            <input type="hidden" name="" id="odonto-id">
                                            Paciente: <span id="nombres-apellidos"> </span><br>
                                            Cédula: <span id="cedula"> </span><br>

                                        </address> -->

                                        Cita ID: <span id="cita-id"></span><br>
                                        Medico: <span id="medico-nombre"></span><br>

                                    </div>

                                    <div class="col-sm-4 invoice-col">

                                        <address>
                                            <strong></strong><br>

                                        </address>
                                    </div>

                                    <div class="col-sm-4 invoice-col">

                                        <button type="button" id="btn-editar" class="btn btn-warning"><i
                                                class="fas fa-pencil mr-2"></i>
                                            Editar
                                        </button>

                                        <button type="button" id="btn-guardar-motivo" class="btn btn-success"><i
                                                class="fas fa-save mr-2"></i>Guardar Motivo de Consulta</button>

                                    </div>

                                </div>
                                <form>

                                    <div class="row">
                                        <div class="col-sm-4">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Motivo Consulta</label>
                                                <textarea class="form-control" id="motivo-consulta" rows="7"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Historia de la Enfermedad Actual</label>
                                                <textarea class="form-control" rows="7" id="enfermedad-actual"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Antecedentes Personales</label>
                                                <textarea class="form-control" rows="7" id="antecedentes"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-sm-4">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Antecedentes Familiares</label>
                                                <textarea class="form-control" rows="5" id="ant-familiares"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>

                                        <div class="col-sm-4">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Examen Fisico</label>
                                                <textarea class="form-control" rows="5" id="examen-fisico"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Plan</label>
                                                <textarea class="form-control" rows="5" id="plan"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 
                                    <div class="row">
                                       
                                    </div> -->


                                    <div class="row">
                                        <div class="col-sm-6">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Alergias</label>
                                                <textarea class="form-control" rows="3" id="alergias"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label>Evolucion</label>
                                                <textarea class="form-control" rows="3" id="evolucion"
                                                    placeholder="Enter ..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>

                        <!-- 
                        <div class="tab-pane" id="tab_7">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label>TRATAMIENTO</label>
                                            <div class="d-flex align-items-center">
                                                <input type="hidden" id="" value="1">
                                                <select class="form-control-sm" id="tratamiento-odonto"
                                                    style="width: 85%;" aria-hidden="true">
                                                 
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <div id="main">

                                            <div id="odontograma-wrapper">
                                                <h2>Odontograma</h2>
                                                <div id="odontograma"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped table-sm" id="tabla-odontograma">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Pieza</th>
                                                    <th>Cuadrante</th>
                                                    <th>Diagnostico</th>
                                                    <th>Enfermedad</th>
                                                    <th>Codigo CIE 10</th>
                                                    <th>Procedimiento</th>
                                                    <th>Fecha</th>
                                                    <th>Doctor</th>
                                                    <th>Realizado</th>
                                                    <th>Fecha Modificacion</th>
                                                </tr>
                                            </thead>
                                            <tbody>


                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                            </div>
                        </div> -->



                        <div class="tab-pane" id="tab_2">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">

                                    <div class="card-body">
                                        <div class="row">

                                        </div>



                                    </div>



                                </div>

                                <section class="content">
                                    <div class="container-fluid">
                                        <button class="btn btn-secondary btn-lg" data-toggle="modal"
                                            data-target="#modal-registrar-producto" data-backdrop="static"
                                            data-keyboard="false"><i class="fa fa-plus mr-2"></i>Agregar
                                            Medicamento</button>
                                        <div class="d-flex justify-content-end mt-3">
                                            Nº. # Receta: |<input type="text" class="text-end" disabled
                                                id="nuevo-num-receta1111">
                                            <input type="texto" disabled id="id-rece" name="">
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">

                                                        <!-- Mensaje de advertencia -->
                                                        <div id="mensaje-no-receta" style="display: none;"></div>

                                                        <!-- CONTENEDOR DE INPUTS -->
                                                        <div id="contenedor-receta-inputs">



                                                            <div class="row align-items-end">
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label>Medicamento</label>
                                                                        <select class="form-control form-control-sm"
                                                                            id="nuevo-medicamento">
                                                                            <option value="0">Seleccione el medicamento
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-1">
                                                                    <div class="form-group">
                                                                        <label>Cantidad</label>
                                                                        <input type="text"
                                                                            class="form-control form-control-sm solo-numeros"
                                                                            id="nuevo-cantidad">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-1">
                                                                    <div class="form-group">
                                                                        <label>Dosis</label>
                                                                        <select class="form-control form-control-sm"
                                                                            id="dosis">
                                                                            <option value="0">Seleccione</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-1">
                                                                    <div class="form-group">
                                                                        <label>Vía</label>
                                                                        <select class="form-control form-control-sm"
                                                                            id="via">
                                                                            <option value="0">Seleccione</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-1">
                                                                    <div class="form-group">
                                                                        <label>Frecuencia</label>
                                                                        <select class="form-control form-control-sm"
                                                                            id="frecuencia">
                                                                            <option value="0">Seleccione</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-2">
                                                                    <div class="form-group">
                                                                        <label>Duración</label>
                                                                        <input type="text"
                                                                            class="form-control form-control-sm"
                                                                            id="duracion">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-2">
                                                                    <div class="form-group">
                                                                        <label>Observación</label>
                                                                        <input type="text"
                                                                            class="form-control form-control-sm"
                                                                            id="obs">
                                                                    </div>
                                                                </div>


                                                                <!-- Botón Guardar -->
                                                                <div class="col-md-1 text-end">
                                                                    <div class="form-group">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-success"
                                                                            id="btn-guardar-nuevo-receta"> +
                                                                            Guardar</button>
                                                                    </div>
                                                                </div>

                                                                <!--    <div class="col-md-1 text-end">
                                                                <div class="form-group">
                                                                    <label>&nbsp;</label><br>
                                                                    <button type="button" class="btn btn-sm btn-success"
                                                                        id="btn-agregar" title="Agregar">+ Agregar</button>
                                                                </div>
                                                            </div> -->
                                                            </div>




                                                        </div>
                                                    </div>



                                                    <!-- Botón Crear Receta -->
                                                    <button id="crear-receta-btn" style="display: none;"
                                                        class="btn btn-success">Crear Nueva Receta</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </section>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table style="display: none;" class="table table-striped" id="tabla-recetas">
                                            <thead>
                                                <tr>
                                                    <th>Cantidad</th>
                                                    <th>Medicamento</th>
                                                    <th>Dosis</th>
                                                    <th>Frecuencia</th>
                                                    <th>Via</th>
                                                    <th>Duracion</th>
                                                    <th>Observacion</th>
                                                    <th>Editar</th>
                                                    <th>Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productos-agregados">


                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                                <div class="row d-none">

                                    <div class="col-6">

                                        <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">

                                        </p>
                                    </div>

                                    <div class="col-6">


                                        <div class="table-responsive">
                                            <table class="table">
                                                <tr>
                                                    <th style="width:50%">Subtotal:</th>
                                                    <td id="subtotal">$</td>
                                                </tr>
                                                <tr>
                                                    <th>IVA (12%)</th>
                                                    <td id="iva">$</td>
                                                </tr>
                                                <!--  <tr>
                                                    <th>Descuento:</th>
                                                    <td id="orden-descuento">$</td>
                                                 </tr>-->
                                                <tr>
                                                    <th>Total:</th>
                                                    <td id="total">$</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                </div>



                            </div>

                        </div>


                        <!--       <div class="tab-pane" id="tab_2">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                  
                                </div>

                                <section class="content">
                                    <div class="container-fluid">
                                        <button class="btn btn-secondary btn-lg" data-toggle="modal"
                                            data-target="#modal-registrar-producto" data-backdrop="static"
                                            data-keyboard="false"><i class="fa fa-plus mr-2"></i>Agregar
                                            Medicamento</button>
                                        <div class="d-flex justify-content-end mt-3">
                                            Nº. # Receta: |<input type="text" class="text-end" disabled
                                                id="nuevo-orden-receta">
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row align-items-end">
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label>Medicamento</label>
                                                                    <select class="form-control form-control-sm"
                                                                        id="nuevo-medicamento">
                                                                        <option value="0">Seleccione el medicamento
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-1">
                                                                <div class="form-group">
                                                                    <label>Cantidad</label>
                                                                    <input type="text"
                                                                        class="form-control form-control-sm solo-numeros"
                                                                        id="nuevo-cantidad">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-1">
                                                                <div class="form-group">
                                                                    <label>Dosis</label>
                                                                    <select class="form-control form-control-sm"
                                                                        id="dosis">
                                                                        <option value="0">Seleccione</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-1">
                                                                <div class="form-group">
                                                                    <label>Vía</label>
                                                                    <select class="form-control form-control-sm"
                                                                        id="via">
                                                                        <option value="0">Seleccione</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-1">
                                                                <div class="form-group">
                                                                    <label>Frecuencia</label>
                                                                    <select class="form-control form-control-sm"
                                                                        id="frecuencia">
                                                                        <option value="0">Seleccione</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label>Duración</label>
                                                                    <input type="text"
                                                                        class="form-control form-control-sm"
                                                                        id="duracion">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label>Observación</label>
                                                                    <input type="text"
                                                                        class="form-control form-control-sm" id="obs">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-1 text-end">
                                                                <div class="form-group">
                                                                    <label>&nbsp;</label><br>
                                                                    <button type="button" class="btn btn-sm btn-success"
                                                                        id="btn-agregar" title="Agregar">+
                                                                        Agregar</button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </section>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Cantidad</th>
                                                    <th>Medicamento</th>
                                                    <th>Dosis</th>
                                                    <th>Frecuencia</th>
                                                    <th>Via</th>
                                                    <th>Duracion</th>
                                                    <th>Observacion</th>
                                                    <th>Precio</th>
                                                    <th>Total</th>
                                                    <th>Editar</th>
                                                    <th>Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productos-agregados">


                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                                <div class="row d-none">

                                    <div class="col-6">

                                        <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">

                                        </p>
                                    </div>

                                    <div class="col-6">


                                        <div class="table-responsive">
                                            <table class="table">
                                                <tr>
                                                    <th style="width:50%">Subtotal:</th>
                                                    <td id="subtotal">$</td>
                                                </tr>
                                                <tr>
                                                    <th>IVA (12%)</th>
                                                    <td id="iva">$</td>
                                                </tr>
                                              
                                                <tr>
                                                    <th>Total:</th>
                                                    <td id="total">$</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                </div>



                            </div>

                        </div> -->




                        <div class="tab-pane" id="tab_14">



                            <div id="collapseOne" class="collapse show" data-parent="#accordion">




                                <div class="card-body">


                                    <div class="card-body">
                                       <!--  <button class="btn btn-secondary btn-lg" data-toggle="modal"
                                            data-target="#modal-registrar-cie" data-backdrop="static"
                                            data-keyboard="false"><i class="fa fa-plus mr-2"></i>Registrar Diagnostico
                                            CIE-10
                                        </button> -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>DIAGNOSTICOS</label>
                                                    <div class="d-flex align-items-center">
                                                        <input type="hidden" id="cantidad" value="1">
                                                        <select class="form-control-sm" id="nuevo-diagnostico1"
                                                            style="width: 75%;" aria-hidden="true">
                                                            <!-- Options for select -->
                                                        </select>

                                                    </div>
                                                </div>

                                                <!--   <div class="row">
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
                                                            <tbody id="tabla-diagnostico1">


                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
 -->

                                                <div class="row">
                                                    <div class="col-12 table-responsive">
                                                        <table class="table table-striped" id="tabla-diagnostic">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Tipo Diagnostico</th>
                                                                    <th>Diagnostico</th>
                                                                    <th>Editar</th>
                                                                    <th>Eliminar</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tabla-diagnostico1">


                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>


                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>SELECCIONE EL TIPO DE DIAGNOSTICO</label>
                                                    <div class="d-flex align-items-center">
                                                        <select class="form-control-sm" id="tipo_diagnostico"
                                                            style="width: 75%;" aria-hidden="true">
                                                            <option value="0">Seleccione el tipo de diagnostico</option>

                                                        </select>
                                                        <button id="btn-agregar-diagnosticos-definitivos"
                                                            class="btn btn-primary ml-2"><i
                                                                class="fas fa-plus mr-2"></i> Agregar</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                        <div class="row">

                                        </div>

                                    </div>



                                </div>






                            </div>

                        </div>


                        <!--    <div class="tab-pane" id="tab_4">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">


                                                        <div class="row">

                                                            <div class="col-md-4">
                                                                <label>Orden Imagen</label>
                                                                <br>
                                                                <select class="form-control form-control-sm"
                                                                    id="nuevo-imagen" style="width: 75%;"
                                                                    aria-hidden="true">
                                                                    <option value="0">Seleccione Imagen</option>

                                                                </select>

                                                            </div>
                                                           
                                                            <div class="col-md-1">

                                                                <label for="campo2">Orden</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    disabled id="nuevo-orden">

                                                            </div>
                                                        
                                                            <div class="col-md-1 d-none">

                                                                <label for="campo3">Lateralidad</label>
                                                                <select type="text" class="form-control form-control-sm"
                                                                    id="lateralidad">
                                                                    <option value="1">Seleccione lateralidad
                                                                    </option>
                                                                    <option value="1">Izquierda</option>
                                                                    <option value="2">Derecha</option>

                                                                </select>


                                                            </div>

                                                         
                                                            <div class="col-md-2">

                                                                <label for="campo5">Justificacion</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="justificacion">

                                                            </div>
                                                         
                                                            <div class="col-md-2">

                                                                <label for="campo6">Resumen Clinico</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="resumen">

                                                            </div>
                                                            <div class="col-md-1">


                                                                <label for="campo6"> . </label>
                                                                <br>
                                                                <button type="button"
                                                                    class="btn btn-primary form-control form-control-sm"
                                                                    id="btn-agregar-orden">AGREGAR</button>

                                                            </div>
                                                        </div>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </section>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Orden</th>
                                                    <th>Codigo</th>
                                                    <th>Lateralidad</th>
                                                    <th>Justificacion</th>
                                                    <th>Resumen Clinico</th>
                                                    <th>Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="orden-clinico">


                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                            </div>
                        </div>



                        
 -->


                        <div class="tab-pane" id="tab_4">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">


                                                        <div class="row">

                                                            <div class="col-md-4">
                                                                <label>Orden Imagen</label>
                                                                <br>
                                                                <select class="form-control form-control-sm"
                                                                    id="nuevo-imagen" style="width: 75%;"
                                                                    aria-hidden="true">
                                                                    <option value="0">Seleccione Imagen</option>

                                                                </select>

                                                            </div>
                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-1">

                                                                <label for="campo2">Orden</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    disabled id="nuevo-orden">

                                                            </div>
                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-1 d-none">

                                                                <label for="campo3">Lateralidad</label>
                                                                <select type="text" class="form-control form-control-sm"
                                                                    id="lateralidad">
                                                                    <option value="1">Seleccione lateralidad
                                                                    </option>
                                                                    <option value="1">Izquierda</option>
                                                                    <option value="2">Derecha</option>

                                                                </select>


                                                            </div>

                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-2">

                                                                <label for="campo5">Justificacion</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="justificacion">

                                                            </div>
                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-2">

                                                                <label for="campo6">Resumen Clinico</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="resumen">

                                                            </div>
                                                            <div class="col-md-1">


                                                                <label for="campo6"> . </label>
                                                                <br>
                                                                <button type="button"
                                                                    class="btn btn-primary form-control form-control-sm"
                                                                    id="btn-guardar-orden">Guardar</button>

                                                            </div>
                                                        </div>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </section>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped" id="tabla-orden-imagenes">
                                            <thead>
                                                <tr>
                                                    <th>Orden</th>
                                                    <th>Codigo</th>
                                                    <th>Lateralidad</th>
                                                    <th>Justificacion</th>
                                                    <th>Resumen Clinico</th>
                                                    <th>Editar</th>
                                                    <th>Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="orden-clinico">


                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                            </div>
                        </div>

                        <div class="tab-pane active" id="tab_6">
                            <div class="form-group row">
                                <!--          <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6"> 
                                            <h2>Paciente: <span id="resumen-paciente"></span> </h2>
                                            <p>Cedula: <span id="resumen-cedula"></span> </p>
                                    
                                        </div>
                                        <div class="col-md-6">
                                           
                                            <h2>Numero Historia Clinica: <span id="resumen-historianumero"></span> </h2>
                                            <p>Edad: <span id="resumen-edad"></span> - Fecha Nacimiento: <span
                                                    id="resumen-fechanac"></span> </p>
                                         
                                        </div>
                                    </div>
                                </div>
 -->
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body overflow-auto" id="resumen-historial"
                                            style="height: 500px;">
                                            <!-- Loader aquí -->
                                            <div id="loader" style="display:none; text-align: center;">
                                                <i class="fas fa-spinner fa-spin"></i> Cargando...
                                            </div>

                                            <!-- Aquí se mostrará el historial de citas una vez cargado -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane" id="tab_8">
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

                                                </div>


                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12 d-none">
                                                            <div class="form-group">
                                                                <label>Observacion:</label>
                                                                <textarea id="motivo-observacion" class="form-control"
                                                                    rows="5">Ninguna</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 d-none">
                                                            <div class="form-group">
                                                                <label>Recomendacion:</label>
                                                                <textarea id="motivo-recomendacion" class="form-control"
                                                                    rows="5">Ninguna</textarea>
                                                            </div>

                                                        </div>


                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Cabeza:</label>
                                                                <textarea id="motivo-cabeza" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Cuello:</label>
                                                                <textarea id="motivo-cuello" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Pulmones:</label>
                                                                <textarea id="motivo-pulmones" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Corazon:</label>
                                                                <textarea id="motivo-corazon" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Abdomen:</label>
                                                                <textarea id="motivo-abdomen" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Extremidades:</label>
                                                                <textarea id="motivo-extremidades" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>PP:</label>
                                                                <textarea id="motivo-pp" class="form-control"
                                                                    rows="2"></textarea>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Otros:</label>
                                                                <textarea id="motivo-otros" class="form-control"
                                                                    rows="2"></textarea>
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



                     <!--    <div class="tab-pane" id="tab_3">
                            <div class="form-group row">

                                <div class="col-12">

                                    <div class="card card-primary">
                                        <div class="card-header">
                                            <h3 class="card-title">Certificado Medico</h3>
                                        </div>


                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12 col-md-6">


                                                    <div class="form-group row">

                                                        <label for="" class="col-sm-4 col-form-label">Tipo de
                                                            Contingencia</label>
                                                        <div class="col-sm-8">
                                                            <select class="form-control form-control-sm"
                                                                id="tipo-contingencia" required>
                                                                <option value="16">Seleccione el Tipo de Eventualidad
                                                                </option>
                                                                <option value="1">Enfermedad General</option>
                                                                <option value="2">Maternidad</option>
                                                                <option value="3">Enfermedad Profesional</option>
                                                                <option value="4">Accidente de Trabajo</option>
                                                                <option value="5">Reposo Prenatal</option>
                                                                <option value="6">Accidente de Transito</option>
                                                                <option value="7">Enfermedad Catastrofica</option>

                                                            </select>
                                                        </div>


                                                        <label for="cedula" class="col-sm-4 col-form-label">Dias de
                                                            Reposo </label>
                                                        <div class="col-sm-8">
                                                            <input type="text"
                                                                class="form-control form-control-sm  solo-numeros"
                                                                placeholder="1" maxlength="3" minlength="3"
                                                                id="dia-descanso" required>
                                                        </div>

                                                        <label class="col-sm-4 col-form-label">Actividad de
                                                            Trabajo</label>
                                                        <div class="col-sm-8">
                                                            <input type="text"
                                                                class="form-control form-control-sm  solo-letras"
                                                                placeholder="" id="actividad-laboral" required>
                                                        </div>




                                                        <label for="persona-nombres"
                                                            class="col-sm-4 col-form-label">Empresa o Lugar de
                                                            Trabajo</label>
                                                        <div class="col-sm-8">
                                                            <input type="text"
                                                                class="form-control form-control-sm  danger"
                                                                maxlength="150" minlength="4" id="entidad-trabajo"
                                                                name="nombres" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">





                                                        <label for="persona-nombres"
                                                            class="col-sm-4 col-form-label">Direccion</label>
                                                        <div class="col-sm-8">
                                                            <input type="text"
                                                                class="form-control form-control-sm  danger"
                                                                id="direccion-trabajo" name="nombres" required>
                                                        </div>

                                                        <label for="persona-nombres"
                                                            class="col-sm-4 col-form-label">Tipo de Aislamiento</label>
                                                        <div class="col-sm-8">
                                                            <select class="form-control form-control-sm"
                                                                id="tipo-aislamiento" required>
                                                                <option value="16">Seleccione el Tipo de Aislamiento
                                                                </option>
                                                                <option value="1">Aislamiento</option>
                                                                <option value="2">Teletrabajo</option>
                                                                <option value="3">Ninguno</option>

                                                            </select>
                                                        </div>

                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="cedula" class="col-sm-4 col-form-label">Observacion
                                                        </label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control form-control-sm "
                                                                id="observacion-certificado" required>
                                                        </div>

                                                    </div>


                                                </div>


                                            </div>



                                        </div>





                                    </div>



                                </div>



                            </div>

                   
                        </div>
 -->

                        <div class="tab-pane" id="tab_9">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div id="mensaje-no-orden" style="display: none;"></div>

                                                        <div class="row">

                                                            <input type="hidden" id="id-labs" name="">
                                                            <input type="hidden" id="cantidad2" value="1">

                                                            <div class="col-md-4">
                                                                <label>Orden Laboratorio</label>
                                                                <br>
                                                                <select class="form-control form-control-sm"
                                                                    id="nuevo-laboratorio" style="width: 75%;"
                                                                    aria-hidden="true">
                                                                    <option value="0">Seleccione Tipo Examen Laboratorio
                                                                    </option>

                                                                </select>

                                                            </div>
                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-2">

                                                                <label for="campo2">Orden</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    disabled id="nuevo-orden-laboratorio">

                                                            </div>



                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-2">

                                                                <label for="campo5">Justificacion - Motivo
                                                                    Solicitud</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="justificacion-laboratorio">

                                                            </div>
                                                            <!-- Repite la estructura para los otros campos -->
                                                            <div class="col-md-2">

                                                                <label for="campo6">Resumen Clinico</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="resumen-laboratorio">

                                                            </div>
                                                            <div class="col-md-1">


                                                                <label for="campo6"> . </label>
                                                                <br>
                                                                <button type="button"
                                                                    class="btn btn-primary form-control form-control-sm"
                                                                    id="btn-agregar-orden-laboratorio">AGREGAR</button>

                                                            </div>
                                                        </div>


                                                        <button id="crear-orden-btn" style="display: none;"
                                                            class="btn btn-primary">Crear Nueva Orden</button>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </section>



                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table style="display: none;" class="table table-striped" id="orden-lab-tabla">
                                            <thead>
                                                <tr>

                                                    <th>Codigo</th>
                                                    <th>Justificacion - Motivo Solicitud</th>
                                                    <th>Resumen Clinico</th>
                                                    <th>Editar</th>
                                                    <th>Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="orden-labs-cli">


                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                            </div>
                        </div>


                        <!--     <div class="tab-pane" id="tab_9">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">


                                                        <div class="row">

                                                            <div class="col-md-4">
                                                                <label>Orden Laboratorio</label>
                                                                <br>
                                                                <select class="form-control form-control-sm"
                                                                    id="nuevo-laboratorio" style="width: 75%;"
                                                                    aria-hidden="true">
                                                                    <option value="0">Seleccione Tipo Examen Laboratorio
                                                                    </option>

                                                                </select>

                                                            </div>
                                                         
                                                            <div class="col-md-1">

                                                                <label for="campo2">Orden</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    disabled id="nuevo-orden-laboratorio">

                                                            </div>



                                         
                                                            <div class="col-md-2">

                                                                <label for="campo5">Justificacion - Motivo
                                                                    Solicitud</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="justificacion-laboratorio">

                                                            </div>
                                           
                                                            <div class="col-md-2">

                                                                <label for="campo6">Resumen Clinico</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    id="resumen-laboratorio">

                                                            </div>
                                                            <div class="col-md-1">


                                                                <label for="campo6"> . </label>
                                                                <br>
                                                                <button type="button"
                                                                    class="btn btn-primary form-control form-control-sm"
                                                                    id="btn-agregar-orden-laboratorio">AGREGAR</button>

                                                            </div>

                                                        </div>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </section>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Orden</th>
                                                    <th>Codigo</th>
                                                    <th>Justificacion - Motivo Solicitud</th>
                                                    <th>Resumen Clinico</th>
                                                    <th>Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="orden-laboratorio">


                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                            </div>
                        </div> -->


                        <div class="tab-pane" id="tab_11">
                            <!-- /.card-header -->
                            <div class="card-body">

                                <div class="card">
                                    <div class="card-header card-dark d-flex p-0">
                                        <h3 class="card-title p-3 card-dark">Estudios Realizados</h3>

                                    </div>

                                    <div class="card-body">
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tab_1">
                                                <div class="div" style="overflow: auto;">
                                                    <table id="tabla-resultados-img"
                                                        class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 5px">#</th>
                                                                <th>Tipo Estudio</th>
                                                                <th>Medico</th>
                                                                <th>Fecha y Hora</th>
                                                                <th>Estado</th>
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

                        <div class="tab-pane" id="tab_11">


                        </div>





                        <div class="tab-pane" id="tab_12">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">

                                        <div class="row">


                                            <div class="col-12">
                                                <div class="card card-primary card-outline card-tabs">
                                                    <div class="card-header p-0 pt-1 border-bottom-0">
                                                        <ul class="nav nav-tabs" id="custom-tabs-three-tab"
                                                            role="tablist">
                                                            <li class="nav-item">
                                                                <a class="nav-link active"
                                                                    id="custom-tabs-three-home-tab-odo"
                                                                    data-toggle="pill"
                                                                    href="#custom-tabs-three-home-odo" role="tab"
                                                                    aria-controls="custom-tabs-three-home-odo"
                                                                    aria-selected="true">Odontograma</a>
                                                            </li>

                                                            <!--              <li class="nav-item">
                                                                <a class="nav-link" id="custom-tabs-three-hig-tab-a"
                                                                    data-toggle="pill" href="#custom-tabs-three-hig-a"
                                                                    role="tab" aria-controls="custom-tabs-three-hig-a"
                                                                    aria-selected="false">Antecedentes</a>
                                                            </li>


                                                            <li class="nav-item">
                                                                <a class="nav-link" id="custom-tabs-three-hig-tab"
                                                                    data-toggle="pill" href="#custom-tabs-three-hig"
                                                                    role="tab" aria-controls="custom-tabs-three-hig"
                                                                    aria-selected="false">Higiene</a>
                                                            </li>
 -->



                                                            <!-- 

                                                            <li class="nav-item d-none">
                                                                <a class="nav-link" id="custom-tabs-three-settings-tab"
                                                                    data-toggle="pill"
                                                                    href="#custom-tabs-three-settings" role="tab"
                                                                    aria-controls="custom-tabs-three-settings"
                                                                    aria-selected="false">VACUNACION</a>
                                                            </li> -->
                                                        </ul>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="tab-content" id="custom-tabs-three-tabContent">
                                                            <div class="tab-pane fade active show"
                                                                id="custom-tabs-three-home-odo" role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-home-tab-odo">

                                                                <input type="hidden" name="" id="citas-id">
                                                                <input type="hidden" name="" id="paciente-id">
                                                                <div class="card">
                                                                    <!--      <div class="card-header">
                                                                        <h3 class="card-title">Odontograma</h3>
                                                                    </div> -->
                                                                    <!--        <div class="card-body"> -->

                                                                    <div class="info-colores">
                                                                        <div class="info-item">
                                                                            <span
                                                                                class="color-box info-estado-por-hacer"></span>
                                                                            Por Hacerse
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span
                                                                                class="color-box info-estado-encontrado"></span>
                                                                            Encontrado
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span
                                                                                class="color-box info-estado-realizado"></span>
                                                                            Realizado
                                                                        </div>
                                                                    </div>

                                                                    <div class="info-colores "
                                                                        style="margin-inline: 419px;">
                                                                        <div class="info-item">
                                                                            <span><i class="fas fa-tooth"></i><i
                                                                                    class="fas fa-ban"></i> </span>
                                                                            | A -
                                                                            AUSENTE
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span> <i class="fas fa-tooth"></i> <i
                                                                                    class="fas fa-grip-lines"></i>
                                                                            </span> | C - CUELLO
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span> <i class="fas fa-tooth"></i> <i
                                                                                    class="fas fa-times"></i>
                                                                            </span> |
                                                                            EX - EXTRACCION
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span><i
                                                                                    class="fas fa-exclamation-triangle"></i>
                                                                                <i class="fas fa-ambulance"></i></span>
                                                                            | EM - EMERGENCIA
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span> <i class="fas fa-shield-alt"></i>
                                                                                <i class="fas fa-tooth"></i></span>
                                                                            | SLL - SELLANTE
                                                                        </div>
                                                                        <div class="info-item">
                                                                            <span> <i class="fas fa-x-ray"></i> <i
                                                                                    class="fas fa-radiation"></i>
                                                                            </span>
                                                                            | RX - RAYOS X
                                                                        </div>

                                                                    </div>





                                                                    <div class="odontograma-container">
                                                                        <div><strong>Dentición Permanente</strong>
                                                                        </div>
                                                                        <div class="fila">
                                                                            <div class="odontograma"
                                                                                id="odontograma-adultos-superior-izq">
                                                                            </div>
                                                                            <div class="odontograma"
                                                                                id="odontograma-adultos-superior-der">
                                                                            </div>
                                                                        </div>
                                                                        <div class="fila">
                                                                            <div class="odontograma"
                                                                                id="odontograma-adultos-inferior-izq">
                                                                            </div>
                                                                            <div class="odontograma"
                                                                                id="odontograma-adultos-inferior-der">
                                                                            </div>
                                                                        </div>
                                                                        <br>
                                                                        <div class="diente-referencia">

                                                                            <svg viewBox="0 0 50 50" class="diente-svg">
                                                                                <polygon class="vestibular"
                                                                                    points="10,5 40,5 35,15 15,15" />
                                                                                <polygon class="lingual"
                                                                                    points="10,45 40,45 35,35 15,35" />
                                                                                <polygon class="mesial"
                                                                                    points="10,5 15,15 15,35 10,45" />
                                                                                <polygon class="distal"
                                                                                    points="40,5 35,15 35,35 40,45" />
                                                                                <polygon class="oclusal"
                                                                                    points="15,15 35,15 35,35 15,35" />

                                                                                <!-- Flechas y etiquetas -->
                                                                                <line x1="25" y1="5" x2="25" y2="-5"
                                                                                    class="flecha" />
                                                                                <text x="25" y="-8"
                                                                                    class="etiqueta">Vestibular</text>

                                                                                <line x1="25" y1="45" x2="25" y2="55"
                                                                                    class="flecha" />
                                                                                <text x="25" y="60"
                                                                                    class="etiqueta">Lingual -
                                                                                    Palatino</text>

                                                                                <line x1="5" y1="25" x2="-10" y2="25"
                                                                                    class="flecha" />
                                                                                <text x="-15" y="25"
                                                                                    class="etiqueta">Mesial</text>

                                                                                <line x1="45" y1="25" x2="55" y2="25"
                                                                                    class="flecha" />
                                                                                <text x="58" y="25"
                                                                                    class="etiqueta">Distal</text>

                                                                                <line x1="25" y1="25" x2="25" y2="35"
                                                                                    class="flecha" />
                                                                                <text x="25" y="40"
                                                                                    class="etiqueta">Oclusal</text>
                                                                            </svg>
                                                                        </div>
                                                                        <div><strong>Dentición Primaria</strong>
                                                                        </div>
                                                                        <div class="fila">
                                                                            <div class="odontograma"
                                                                                id="odontograma-ninos-superior-izq">
                                                                            </div>
                                                                            <div class="odontograma"
                                                                                id="odontograma-ninos-superior-der">
                                                                            </div>
                                                                        </div>
                                                                        <div class="fila">
                                                                            <div class="odontograma"
                                                                                id="odontograma-ninos-inferior-izq">
                                                                            </div>
                                                                            <div class="odontograma"
                                                                                id="odontograma-ninos-inferior-der">
                                                                            </div>
                                                                        </div>


                                                                    </div>

                                                                    <!-- Aquí pueden ir las tablas u otros elementos asociados -->

                                                                    <!--    </div> -->
                                                                </div>

                                                                <button id="verPdf" class="btn btn-outline-info">
                                                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                                                </button>



                                                                <!-- DataTable para mostrar los tratamientos seleccionados -->
                                                                <table id="tablaTratamientos"
                                                                    class="table table-striped d-none">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Pieza</th>
                                                                            <th>Cuadrante</th>
                                                                            <th>Diagnóstico</th>
                                                                            <th>Enfermedad</th>
                                                                            <th>Procedimiento</th>
                                                                            <th>Fecha</th>
                                                                            <th>Doctor</th>
                                                                            <th>Realizado</th>
                                                                            <th>Fecha Crea.</th>
                                                                            <th>Fecha Modif.</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>



                                                                <!-- DataTable para mostrar los tratamientos seleccionados -->
                                                                <table id="tabla-odonto-listar"
                                                                    class="table table-striped">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>#</th>
                                                                            <th>Pieza</th>
                                                                            <th>Cuadrante</th>
                                                                            <th>Diagnóstico</th>
                                                                            <th>Enfermedad</th>
                                                                            <th>Procedimiento</th>
                                                                            <th>Fecha</th>
                                                                            <th>Doctor</th>
                                                                            <th>Realizado</th>
                                                                            <th>Fecha Crea.</th>
                                                                            <th>Fecha Modif.</th>
                                                                            <th>Editar</th>
                                                                            <th>Eliminar</th>

                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>




                                                            </div>







                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </section>




                            </div>
                        </div>



                        <div class="tab-pane" id="tab_13">
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <section class="content">
                                    <div class="container-fluid">

                                        <div class="row">


                                            <div class="col-12">
                                                <div class="card card-primary card-outline card-tabs">
                                                    <div class="card-header p-0 pt-1 border-bottom-0">
                                                        <ul class="nav nav-tabs" id="custom-tabs-three-tab"
                                                            role="tablist">
                                                            <!--      <li class="nav-item">
                                                                <a class="nav-link active"
                                                                    id="custom-tabs-three-home-tab-odo"
                                                                    data-toggle="pill"
                                                                    href="#custom-tabs-three-home-odo" role="tab"
                                                                    aria-controls="custom-tabs-three-home-odo"
                                                                    aria-selected="true">Odontograma</a>
                                                            </li>
 -->
                                                            <li class="nav-item">
                                                                <a class="nav-link active"
                                                                    id="custom-tabs-three-hig-tab-a" data-toggle="pill"
                                                                    href="#custom-tabs-three-hig-a" role="tab"
                                                                    aria-controls="custom-tabs-three-hig-a"
                                                                    aria-selected="true">Antecedentes</a>
                                                            </li>


                                                            <li class="nav-item">
                                                                <a class="nav-link" id="custom-tabs-three-hig-tab"
                                                                    data-toggle="pill" href="#custom-tabs-three-hig"
                                                                    role="tab" aria-controls="custom-tabs-three-hig"
                                                                    aria-selected="false">Higiene</a>
                                                            </li>




                                                        </ul>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="tab-content" id="custom-tabs-three-tabContent">

                                                            <div class="tab-pane fade" id="custom-tabs-three-hig"
                                                                role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-hig-tab">


                                                                <div class="card-body">

                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-md-1">
                                                                                <h4>Piezas</h4>
                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioPiezas">
                                                                                        <div class="piezash">
                                                                                            <label>16
                                                                                            </label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[1]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>11</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[2]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>26</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[3]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>36</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[4]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>31</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[5]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>46</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[6]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>




                                                                                    </form>
                                                                                </ul>
                                                                            </div>



                                                                            <div class="col-md-1">
                                                                                <h4>.</h4>
                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioPiezas">
                                                                                        <div class="piezash">
                                                                                            <label>17
                                                                                            </label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[7]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>21</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[8]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>27</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[9]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>37</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[10]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>41</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[11]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>47</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[12]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>



                                                                                    </form>
                                                                                </ul>
                                                                            </div>


                                                                            <div class="col-md-1">
                                                                                <h4>.</h4>
                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioPiezas">
                                                                                        <div class="piezash">
                                                                                            <label>55
                                                                                            </label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[13]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>51</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[14]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>65</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[15]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>75</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[16]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>71</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[17]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="piezash">
                                                                                            <label>85</label>
                                                                                            <label><input type="radio"
                                                                                                    name="pie[18]"
                                                                                                    value="Sí">
                                                                                            </label>

                                                                                        </div>


                                                                                        <br>


                                                                                        <button type="button"
                                                                                            id="guardarBtnPiezaHigiente"
                                                                                            class="btn btn-primary">Guardar</button>
                                                                                        <button type="button"
                                                                                            class="d-none"
                                                                                            id="cargarBtnPiezaHigiente">Cargar</button>
                                                                                    </form>
                                                                                </ul>
                                                                            </div>



                                                                            <div class="col-md-1">
                                                                                <h4>Placa</h4>

                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioPlaca">
                                                                                        <div class="placa">
                                                                                            <label><input type="number"
                                                                                                    id="placa1"
                                                                                                    value="0" min="0"
                                                                                                    max="3">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="placa">
                                                                                            <label><input type="number"
                                                                                                    id="placa2"
                                                                                                    value="0" min="0"
                                                                                                    max="3">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="placa">
                                                                                            <label><input type="number"
                                                                                                    id="placa3"
                                                                                                    value="0" min="0"
                                                                                                    max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="placa">
                                                                                            <label><input type="number"
                                                                                                    id="placa4"
                                                                                                    value="0" min="0"
                                                                                                    max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="placa">
                                                                                            <label><input type="number"
                                                                                                    id="placa5"
                                                                                                    value="0" min="0"
                                                                                                    max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="placa">
                                                                                            <label><input type="number"
                                                                                                    id="placa6"
                                                                                                    value="0" min="0"
                                                                                                    max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <button type="button"
                                                                                            id="guardar-placa1"
                                                                                            class="btn btn-success"><i
                                                                                                class="fas fa-check-square"></i></button>


                                                                                    </form>
                                                                                </ul>





                                                                            </div>

                                                                            <div class="col-md-1">
                                                                                <h4>Calc</h4>

                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioCalc">
                                                                                        <div class="calc">
                                                                                            <label><input type="number"
                                                                                                    id="calc1" value="0"
                                                                                                    min="0" max="3">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="calc">
                                                                                            <label><input type="number"
                                                                                                    id="calc2" value="0"
                                                                                                    min="0" max="3">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="calc">
                                                                                            <label><input type="number"
                                                                                                    id="calc3" value="0"
                                                                                                    min="0" max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="calc">
                                                                                            <label><input type="number"
                                                                                                    id="calc4" value="0"
                                                                                                    min="0" max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="calc">
                                                                                            <label><input type="number"
                                                                                                    id="calc5" value="0"
                                                                                                    min="0" max="3">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="calc">
                                                                                            <label><input type="number"
                                                                                                    id="calc6" value="0"
                                                                                                    min="0" max="3">
                                                                                            </label>

                                                                                        </div>

                                                                                        <button type="button"
                                                                                            id="guardar-placa2"
                                                                                            class="btn btn-success"><i
                                                                                                class="fas fa-check-square"></i></button>


                                                                                    </form>
                                                                                </ul>





                                                                            </div>




                                                                            <div class="col-md-1">
                                                                                <h4>Gingivitis</h4>

                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioGin">
                                                                                        <div class="gin">
                                                                                            <label><input type="number"
                                                                                                    id="ging1" value="0"
                                                                                                    min="0" max="1">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="gin">
                                                                                            <label><input type="number"
                                                                                                    id="ging2" value="0"
                                                                                                    min="0" max="1">
                                                                                            </label>

                                                                                        </div>

                                                                                        <div class="gin">
                                                                                            <label><input type="number"
                                                                                                    id="ging3" value="0"
                                                                                                    min="0" max="1">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="gin">
                                                                                            <label><input type="number"
                                                                                                    id="ging4" value="0"
                                                                                                    min="0" max="1">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="gin">
                                                                                            <label><input type="number"
                                                                                                    id="ging5" value="0"
                                                                                                    min="0" max="1">
                                                                                            </label>

                                                                                        </div>


                                                                                        <div class="gin">
                                                                                            <label><input type="number"
                                                                                                    id="ging6" value="0"
                                                                                                    min="0" max="1">
                                                                                            </label>

                                                                                        </div>

                                                                                        <button type="button"
                                                                                            id="guardar-placa3"
                                                                                            class="btn btn-success"><i
                                                                                                class="fas fa-check-square"></i></button>


                                                                                    </form>
                                                                                </ul>





                                                                            </div>

                                                                            <div class="col-md-2">
                                                                                <h4>Enf. Periodontal</h4>
                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioEnf">
                                                                                        <div class="enfp">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="enfp"
                                                                                                    value="1"> Leve
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="enfp">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="enfp"
                                                                                                    value="2"> Moderada
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="enfp">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="enfp"
                                                                                                    value="3"> Severa
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="enfp">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="enfp"
                                                                                                    value="4"> Ninguna
                                                                                            </label>
                                                                                        </div>

                                                                                        <br>


                                                                                        <button type="button"
                                                                                            id="guardar-enfp1"
                                                                                            class="btn btn-primary">Guardar</button>
                                                                                    </form>
                                                                                </ul>
                                                                            </div>




                                                                            <div class="col-md-2">
                                                                                <h4>Mal Ocusion</h4>
                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioangle">
                                                                                        <div class="angle">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="angle"
                                                                                                    value="1">
                                                                                                Angle I
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="angle">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="angle"
                                                                                                    value="2">
                                                                                                Angle II
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="angle">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="angle"
                                                                                                    value="3">
                                                                                                Angle III
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="angle">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="angle"
                                                                                                    value="4">
                                                                                                Ninguna
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <button type="button"
                                                                                            id="guardar-angle"
                                                                                            class="btn btn-primary">Guardar</button>
                                                                                    </form>
                                                                                </ul>
                                                                            </div>

                                                                            <div class="col-md-1">
                                                                                <h4>Fluorosis</h4>
                                                                                <ul class="list-group">
                                                                                    <form id="miFormularioflu">
                                                                                        <div class="fluo">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="fluo"
                                                                                                    value="1"> Leve
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="piezash">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="fluo"
                                                                                                    value="2">
                                                                                                Moderada
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="piezash">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="fluo"
                                                                                                    value="3">
                                                                                                Severa
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <div class="piezash">
                                                                                            <label>
                                                                                                <input type="radio"
                                                                                                    name="fluo"
                                                                                                    value="4">
                                                                                                Ninguna
                                                                                            </label>
                                                                                        </div>
                                                                                        <br>

                                                                                        <button type="button"
                                                                                            id="guardar-fluor"
                                                                                            class="btn btn-primary">Guardar</button>
                                                                                    </form>
                                                                                </ul>
                                                                            </div>



                                                                        </div>

                                                                        <div class="row">

                                                                            <div class="card-body">

                                                                                <div class="card-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label>DIAGNOSTICOS</label>
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <input type="hidden"
                                                                                                        id="cantidado"
                                                                                                        value="1">
                                                                                                    <select
                                                                                                        class="form-control-sm"
                                                                                                        id="nuevo-diagnostico1o"
                                                                                                        style="width: 75%;"
                                                                                                        aria-hidden="true">
                                                                                                        <!-- Options for select -->
                                                                                                    </select>

                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="row">
                                                                                                <div
                                                                                                    class="col-12 table-responsive">
                                                                                                    <table
                                                                                                        id="tabla-diagnostico1o"
                                                                                                        class="table table-striped">
                                                                                                        <thead>
                                                                                                            <tr>

                                                                                                                <th>Tipo
                                                                                                                    Diagnostico
                                                                                                                </th>
                                                                                                                <th>Diagnostico
                                                                                                                </th>

                                                                                                                <th>Eliminar
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody>


                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>

                                                                                            </div>

                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label>SELECCIONE EL
                                                                                                    TIPO DE
                                                                                                    DIAGNOSTICO</label>
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <select
                                                                                                        class="form-control-sm"
                                                                                                        id="tipo_diagnosticoo"
                                                                                                        style="width: 75%;"
                                                                                                        aria-hidden="true">
                                                                                                        <!-- Options for select -->
                                                                                                    </select>
                                                                                                    <button
                                                                                                        id="btn-agregar-diagnosticos-definitivoso"
                                                                                                        class="btn btn-primary ml-2"><i
                                                                                                            class="fas fa-plus mr-2"></i>
                                                                                                        Guardar</button>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>


                                                                                    <div class="row">

                                                                                    </div>

                                                                                </div>



                                                                            </div>

                                                                        </div>




                                                                    </div>



                                                                </div>



                                                            </div>




                                                            <div class="tab-pane fade active show"
                                                                id="custom-tabs-three-hig-a" role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-hig-a">



                                                                <div class="card-body">

                                                                    <div class="row">
                                                                        <div class="col-sm-6">
                                                                            <!-- textarea -->
                                                                            <div class="form-group">
                                                                                <label>Motivo de Consulta</label>
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="mot-consul"
                                                                                    placeholder="Enter ..."></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <!-- textarea -->
                                                                            <div class="form-group">
                                                                                <label>Historia Enfermedad
                                                                                    Actual</label>
                                                                                <textarea class="form-control" rows="2"
                                                                                    id="enf-actu"
                                                                                    placeholder="Enter ..."></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <!-- Columna de Antecedentes Personales -->
                                                                        <div class="col-md-3">
                                                                            <h4>Antecedentes Personales</h4>
                                                                            <ul class="list-group">
                                                                                <form id="miFormulario">
                                                                                    <div class="antecedente">
                                                                                        <label>Alergia a
                                                                                            Antibiótico</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[1]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[1]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Anestésica</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[2]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[2]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Hemorragias</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[3]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[3]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>VIH / SIDA</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[4]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[4]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Tuberculosis</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[5]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[5]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Asma</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[6]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[6]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Diabetes</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[7]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[7]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Hipertensión
                                                                                            Arterial</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[8]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[8]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Enf. Cardiaca</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[9]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[9]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedente">
                                                                                        <label>Otro</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[10]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta[10]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <button type="button"
                                                                                        id="guardarBtn"
                                                                                        class="btn btn-primary">Guardar</button>
                                                                                    <button type="button" class="d-none"
                                                                                        id="cargarBtn">Cargar</button>
                                                                                </form>
                                                                            </ul>
                                                                        </div>

                                                                        <div class="col-md-1">

                                                                        </div>


                                                                        <!-- Columna de Antecedentes Familiares -->
                                                                        <div class="col-md-3">
                                                                            <h4>Antecedentes Familiares</h4>
                                                                            <ul class="list-group">
                                                                                <form id="miFormularioaf">
                                                                                    <div class="antecedentefm">
                                                                                        <label>Cardiopatia</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[1]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[1]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Hipertension
                                                                                            Arterial</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[2]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[2]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Enf. C. Vascular</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[3]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[3]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Endocrino
                                                                                            Metabolico</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[4]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[4]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Cancer</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[5]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[5]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Tuberculosis</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[6]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[6]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Enf. Mental</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[7]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[7]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Enf. Infecciosa
                                                                                        </label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[8]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[8]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Mal Formacion</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[9]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[9]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedentefm">
                                                                                        <label>Otro</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[10]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_familiar[10]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <button type="button"
                                                                                        id="guardarBtnafm"
                                                                                        class="btn btn-primary">Guardar</button>
                                                                                    <button type="button" class="d-none"
                                                                                        id="cargarBtn-afm">Cargar</button>
                                                                                </form>
                                                                            </ul>
                                                                        </div>


                                                                        <div class="col-md-1">

                                                                        </div>

                                                                        <!-- Columna de Antecedentes Estomatognáticos -->
                                                                        <div class="col-md-3">
                                                                            <h4>Estomatognático</h4>

                                                                            <ul class="list-group">
                                                                                <form id="miFormularioesto">
                                                                                    <div class="antecedenteesto">
                                                                                        <label>Labios</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[1]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[1]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Mejillas</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[2]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[2]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Maxilar Superior</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[3]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[3]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Maxilar Inferior</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[4]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[4]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Lengua</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[5]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[5]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Paladar</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[6]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[6]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Piso de la Boca</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[7]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[7]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Carrillos
                                                                                        </label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[8]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[8]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Glandulas
                                                                                            Salivales</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[9]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[9]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>Oro Faringe</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[10]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[10]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <div class="antecedenteesto">
                                                                                        <label>A T M </label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[11]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[11]"
                                                                                                value="No"> No</label>
                                                                                    </div>


                                                                                    <div class="antecedenteesto">
                                                                                        <label>Ganglios</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[12]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[12]"
                                                                                                value="No"> No</label>
                                                                                    </div>


                                                                                    <div class="antecedenteesto">
                                                                                        <label>Otros</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[13]"
                                                                                                value="Sí"> Sí</label>
                                                                                        <label><input type="radio"
                                                                                                name="respuesta_esto[13]"
                                                                                                value="No"> No</label>
                                                                                    </div>

                                                                                    <button type="button"
                                                                                        id="guardarBtnesto"
                                                                                        class="btn btn-primary">Guardar</button>
                                                                                    <button type="button" class="d-none"
                                                                                        id="cargarBtn-esto">Cargar</button>
                                                                                </form>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>



                                                            </div>
                                                            <div class="tab-pane fade" id="custom-tabs-three-settings"
                                                                role="tabpanel"
                                                                aria-labelledby="custom-tabs-three-settings-tab">




                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </section>




                            </div>
                        </div>




                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


<!-- MODAL DETALLE CONSULTA COMPRA -->
<div class="modal fade" id="modal-registrar-producto">
    <div class="modal-dialog">

        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Registrar Medicamento</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <label for="cedula" class="col-12 col-form-label">Ingrese el nombre del medicamento</label>
                <div class="col-12">
                    <input type="text" class="form-control form-control-sm soloLetras" placeholder="Paracetamol"
                        maxlength="50" minlength="50" id="nuevo-medicamento2" required>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="button" id="btn-guardar-producto" class="btn btn-primary">Guardar</button>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="observacionesModal">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">REGISTRO</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-group">
                    <label for="odontograma-diagnostico">ENFERMEDAD</label>
                    <select class="form-control" id="odontograma-enfermedad" style="width: 100%;">

                    </select>

                </div>
                <div class="col-12 col-md-3">
                    <div class="form-group">
                        <label>TRATAMIENTO</label>
                        <div class="d-flex align-items-center">
                            <input type="hidden" id="" value="1">
                            <select class="form-control-sm" id="tratamiento-odonto" style="width: 85%;"
                                aria-hidden="true">

                            </select>

                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="odontograma-procedimiento">PROCEDIMIENTO</label>
                    <select class="form-control" id="odontograma-procedimiento" style="width: 100%;">
                        <!-- Options for select -->
                    </select>

                </div>
                <div class="form-group">
                    <label for="observacionesTextarea">Ingrese una observación</label>
                    <textarea id="observacionesTextarea" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button id="guardarObservacionesBtn" type="button" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </div>
</div>


<!-- <script src="<?= BASE ?>views/plugins/jquery//knockout-2.0.0.js"></script>
<script src="<?= BASE ?>views/plugins/jquery/odo/jquery.svg.min.js"></script>
<script src="<?= BASE ?>views/plugins/jquery/odo/jquery.svggraph.min.js"></script>

 -->



<!-- RECETAS -->
<style>
.modal-full-custom {
    max-width: 95%;
}

.modal-full-custom {
    max-width: 98%;
}
</style>

<div class="modal fade" id="modalEditarNewReceta" tabindex="-1" role="dialog"
    aria-labelledby="modalEditarRecetaNewLabsLabel" aria-hidden="true">

    <div class="modal-dialog modal-full-custom" role="document">

        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">

                <h5 class="modal-title text-white" id="modalEditarRecetaNewLabsLabel">
                    <i class="fas fa-prescription-bottle-alt mr-2"></i>
                    Editar Receta
                </h5>

                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <!-- BODY -->
            <div class="modal-body">

                <!-- NUMERO RECETA -->
                <div class="row mb-3">

                    <div class="col-md-3">

                        <div class="form-group">
                            <label># de Receta</label>

                            <input id="nuevo-num-new-receta" disabled class="form-control text-center font-weight-bold">
                        </div>

                    </div>

                </div>

                <!-- FORMULARIO EN UNA SOLA FILA -->
                <div class="row align-items-end">

                    <!-- MEDICAMENTO -->
                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Medicamento</label>

                            <select id="new-medicamento-modal" class="form-control form-control-sm">

                                <option value="0">
                                    Seleccione
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- CANTIDAD -->
                    <div class="col-md-1">

                        <div class="form-group">

                            <label>Cant.</label>

                            <input id="new-editar-cantidad" class="form-control form-control-sm solo-numeros">

                        </div>

                    </div>

                    <!-- DOSIS -->
                    <div class="col-md-1">

                        <div class="form-group">

                            <label>Dosis</label>

                            <select id="new-dosis-modal" class="form-control form-control-sm">

                                <option value="0">
                                    Seleccione
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- FRECUENCIA -->
                    <div class="col-md-2">

                        <div class="form-group">

                            <label>Frecuencia</label>

                            <select id="new-frecuencia-modal" class="form-control form-control-sm">

                                <option value="0">
                                    Seleccione
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- VIA -->
                    <div class="col-md-1">

                        <div class="form-group">

                            <label>Vía</label>

                            <select id="new-via-modal" class="form-control form-control-sm">

                                <option value="0">
                                    Seleccione
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- DURACION -->
                    <div class="col-md-1">

                        <div class="form-group">

                            <label>Días</label>

                            <input id="new-duracion-resumen" class="form-control form-control-sm">

                        </div>

                    </div>

                    <!-- OBS -->
                    <div class="col-md-1">

                        <div class="form-group">

                            <label>Obs.</label>

                            <input id="new-observacion-resumen" class="form-control form-control-sm">

                        </div>

                    </div>

                    <!-- BOTON -->
                    <div class="col-md-1">
                        <div class="form-group">


                            <button type="button" class="btn btn-success btn-sm btn-block"
                                id="agg-orden-labs-new-receta">

                                + Guardar
                            </button>
                        </div>

                    </div>

                </div>


                <hr>

                <!-- TABLA -->
                <div class="row">

                    <div class="col-12 table-responsive">

                        <table class="table table-bordered table-hover table-striped" id="orden-lab-tabla-new">

                            <thead class="bg-primary text-white">

                                <tr>

                                    <th>Cantidad</th>
                                    <th>Medicamento</th>
                                    <th>Dosis</th>
                                    <th>Frecuencia</th>
                                    <th>Vía</th>
                                    <th>Duración</th>
                                    <th>Observación</th>
                                    <th>PV</th>
                                    <th>TT</th>
                                    <th width="100">Editar</th>
                                    <th width="100">Eliminar</th>

                                </tr>

                            </thead>

                            <tbody id="receta-cli-e-new">

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-dismiss="modal">

                    <i class="fas fa-times mr-2"></i>
                    Cerrar
                </button>

                <button type="button" class="btn btn-primary" id="guardarEdicionOrdenNewReceta">

                    <i class="fas fa-save mr-2"></i>
                    Guardar Cambios
                </button>

            </div>

        </div>

    </div>

</div>

<div class="modal fade" id="modalEditarReceta" tabindex="-1" role="dialog" aria-labelledby="modalEditarRecetaLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditarRecetaLabel">Editar Receta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formEditarReceta">
                    <!-- Campo oculto para el ID de la receta -->
                    <input type="hidden" id="editar-receta-id">

                    <div class="form-group">
                        <label for="editar-cantidad">Cantidad</label>
                        <input type="number" id="editar-cantidad" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="editar-producto">Producto</label>
                        <input type="text" id="editar-producto" class="form-control" disabled>
                    </div>

                    <div class="form-group">
                        <label for="editar-dosis">Dosis</label>
                        <select id="editar-dosis" class="form-control">
                            <!-- Las opciones se cargarán dinámicamente -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editar-frecuencia">Frecuencia</label>
                        <select id="editar-frecuencia" class="form-control">
                            <!-- Las opciones se cargarán dinámicamente -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editar-via">Via</label>
                        <select id="editar-via" class="form-control">
                            <!-- Las opciones se cargarán dinámicamente -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editar-duracion">Duración</label>
                        <input type="text" id="editar-duracion" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="editar-observacion">Observación</label>
                        <input type="text" id="editar-observacion" class="form-control">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarEdicionReceta">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal-registrar-certificado" tabindex="-1" role="dialog"
    aria-labelledby="modalRegistrarCertificadoLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

        <div class="modal-content shadow-lg border-0">

            <!-- HEADER -->
            <div class="modal-header bg-primary">

                <h5 class="modal-title text-white" id="modalRegistrarCertificadoLabel">
                    <i class="fas fa-file-medical mr-2"></i>
                    CERTIFICADO MÉDICO
                </h5>

                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <!-- BODY -->
            <div class="modal-body">

                <div class="row">

                    <!-- TIPO CONTINGENCIA -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Tipo de Contingencia
                        </label>

                        <select class="form-control" id="tipo-contingencia2">
                        
                        </select>
                    </div>

                    <!-- DIAS REPOSO -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Días de Reposo
                        </label>

                        <input type="text"
                            class="form-control solo-numeros"
                            placeholder="Ej: 3"
                            maxlength="3"
                            id="dia-descanso"
                            required>
                    </div>

                    <!-- ACTIVIDAD -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Actividad Laboral
                        </label>

                        <input type="text"
                            class="form-control"
                            placeholder="Ingrese actividad laboral"
                            id="actividad-laboral"
                            required>
                    </div>

                    <!-- EMPRESA -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Empresa o Lugar de Trabajo
                        </label>

                        <input type="text"
                            class="form-control"
                            placeholder="Ingrese empresa"
                            maxlength="150"
                            id="entidad-trabajo"
                            required>
                    </div>

                    <!-- DIRECCION -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Dirección
                        </label>

                        <input type="text"
                            class="form-control"
                            placeholder="Ingrese dirección"
                            id="direccion-trabajo"
                            required>
                    </div>

                    <!-- AISLAMIENTO -->
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">
                            Tipo de Aislamiento
                        </label>

                        <select class="form-control" id="tipo-aislamiento2">
                         
                        </select>
                    </div>

                    <!-- OBSERVACION -->
                    <div class="col-12 mb-2">
                        <label class="font-weight-bold">
                            Observación
                        </label>

                        <textarea
                            class="form-control"
                            rows="3"
                            id="observacion-certificado"
                            placeholder="Ingrese observaciones"></textarea>
                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer bg-light">

                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>
                    Cerrar
                </button>

                <button type="button" class="btn btn-primary" id="guardarCertificadoMedico">
                    <i class="fas fa-save mr-1"></i>
                    Guardar Certificado
                </button>

            </div>

        </div>

    </div>

</div>




/**MODAL CONSENTIMIENTO */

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

<!-- Modal para seleccionar tratamiento -->
<div class="modal fade" id="modalTratamiento" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Seleccionar Tratamiento</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formTratamiento">
                    <input type="hidden" id="dienteSeleccionado">
                    <input type="hidden" id="caraSeleccionada">

                    <div class="form-group">
                        <label for="estadoTratamiento">Estado del Tratamiento</label>
                        <select id="estadoTratamiento" class="form-control">
                            <option value="Por hacerse">Por hacerse</option>
                            <option value="Encontrado">Encontrado</option>
                            <option value="Realizado">Realizado</option>
                        </select>
                    </div>


                    <div class="form-group">
                        <label for="tratamiento">Diagnostico</label>
                        <select class="form-control-sm" id="tratamiento-odontograma">
                            <!-- Options for select -->
                        </select>
                    </div>

                    <input type="hidden" id="cantidad" value="1">

                    <div class="form-group">
                        <label>Enfermedad</label>
                        <select class="form-control-sm" id="odonto-diagnostico">
                        </select>

                    </div>

                    <div class="form-group">
                        <label for="">Procedimiento </label>
                        <select class="form-control-sm" id="odonto-procedimiento">
                        </select>

                    </div>
                    <div class="form-group">
                        <label for="observacionesTextarea">Ingrese una observación</label>
                        <textarea id="odonto-observacion" class="form-control" rows="2"></textarea>
                    </div>

                    <button type="button" id="agregarTratamiento" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para seleccionar tratamiento -->
<div class="modal fade" id="modalTratamientoEditar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Seleccionar Tratamiento</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formTratamiento">
                    <input type="hidden" id="EdienteSeleccionado">
                    <input type="hidden" id="EcaraSeleccionada">
                    <input type="hidden" id="editar-detodonto-id">

                    <div class="form-group">
                        <label for="cedula" class="col-12 col-form-label">Pieza</label>
                        <div class="col-12">
                            <input type="text" class="form-control form-control-sm " disabled maxlength="50"
                                minlength="50" id="e-numero-pieza">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cedula" class="col-12 col-form-label">Cuadrante</label>
                        <div class="col-12">
                            <input type="text" class="form-control form-control-sm " disabled maxlength="50"
                                minlength="50" id="e-cuadrante">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="estadoTratamiento">Estado del Tratamiento</label>
                        <select id="EestadoTratamiento" class="form-control">
                            <option value="Por hacerse">Por hacerse</option>
                            <option value="Encontrado">Encontrado</option>
                            <option value="Realizado">Realizado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Diagnostico</label>
                        <select class="form-control-sm" id="Eodonto-diagnostico">
                        </select>

                    </div>
                    <div class="form-group">
                        <label for="">Enfermedad</label>
                        <select class="form-control-sm" id="Etratamiento-odontograma">
                            <!-- Options for select -->
                        </select>
                    </div>

                    <input type="hidden" id="cantidad" value="1">


                    <div class="form-group">
                        <label for="">Procedimiento </label>
                        <select class="form-control-sm" id="Eodonto-procedimiento">
                        </select>

                    </div>
                    <div class="form-group">
                        <label for="observacionesTextarea">Ingrese una observación</label>
                        <textarea id="Eodonto-observacion" class="form-control" rows="2"></textarea>
                    </div>

                    <button type="button" id="EagregarTratamiento" class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para seleccionar tratamiento -->
<div class="modal fade" id="modalTratamientoEliminar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Seleccionar Tratamiento</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formTratamiento">
                    <input type="hidden" id="EdienteSeleccionado">
                    <input type="hidden" id="EcaraSeleccionada">
                    <input type="text" id="eliminar-detodonto-id">

                    <div class="form-group">
                        <label for="cedula" class="col-12 col-form-label">Pieza</label>
                        <div class="col-12">
                            <input type="text" class="form-control form-control-sm " disabled maxlength="50"
                                minlength="50" id="eli-numero-pieza">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cedula" class="col-12 col-form-label">Cuadrante</label>
                        <div class="col-12">
                            <input type="text" class="form-control form-control-sm " disabled maxlength="50"
                                minlength="50" id="eli-cuadrante">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="estadoTratamiento">Estado del Tratamiento</label>
                        <select id="EestadoTratamientoEliminar" class="form-control">
                            <option value="Vacio">Vacio</option>

                        </select>
                    </div>


                    <button type="button" id="EguardarEliminar" class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Carilla -->
<div class="modal fade" id="modalCarilla" tabindex="-1" aria-labelledby="modalCarillaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCarillaLabel">Seleccionar Carilla</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="numeroDiente">Número de Diente:</label>
                <input type="text" id="numeroDiente" class="form-control" disabled />

                <label for="estadoCarilla">Elemento Componente:</label>
                <input type="text" id="estadoCarilla" class="form-control" disabled />

                <label for="estadoCarillaSeleccionado">Selecciona un estado:</label>
                <select id="estadoCarillaSeleccionado" class="form-control">
                    <option value="Por hacer">Por hacer</option>
                    <option value="Encontrado">Encontrado</option>
                    <option value="Realizado">Realizado</option>
                    <option value="Vacio">Eliminar Componente</option>
                </select>

                <div class="form-group">
                    <label>Seleccione el tratamiento</label>
                    <select id="carillaTratamiento" class="form-control-sm ">
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarCarilla">Guardar</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditarDiagnostico" tabindex="-1" role="dialog"
    aria-labelledby="modalEditarDiagnosticoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditarRecetaLabel">Editar Diagnostico</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formEditarReceta">
                    <!-- Campo oculto para el ID de la receta -->
                    <input type="hidden" id="editar-diagnostico-id">




                    <div class="form-group">
                        <label for="">Diagnostico</label>
                        <select id="editar-diagnostico" disabled class="form-control">
                            <!-- Las opciones se cargarán dinámicamente -->
                        </select>

                    </div>

                    <div class="form-group">
                        <label for="">Tipo de Diagnostico</label>
                        <select id="editar-tdiagnostico" class="form-control">
                            <!-- Las opciones se cargarán dinámicamente -->
                        </select>
                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarEdicionDiagnostico">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditarOrdenesImagenes" tabindex="-1" role="dialog"
    aria-labelledby="modalEditarOrdenesImagenesLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditarOrdenesImagenesLabel">Editar Ordenes Imagenes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formEditarOrdenesImagenes">
                    <!-- Campo oculto para el ID de la receta -->
                    <input type="hidden" id="editar-orden-id">




                    <div class="form-group">
                        <label for="">Tipo de Imagenes</label>
                        <select id="editar-tipoestudio" disabled class="form-control">
                            <!-- Las opciones se cargarán dinámicamente -->
                        </select>

                    </div>

                    <div class="form-group">
                        <label for="">Justificacion</label>
                        <input id="editar-justificacion" class="form-control">
                        <!-- Las opciones se cargarán dinámicamente -->

                    </div>

                    <div class="form-group">
                        <label for="">Resumen</label>
                        <input id="editar-resumen" class="form-control">
                        <!-- Las opciones se cargarán dinámicamente -->

                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarEdicionOrden">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>



<style>
#modalEditarOrdenesNewLabs .modal-dialog {
    max-width: 95%;
}

#modalEditarOrdenesNewLabs .modal-body {
    padding: 1rem;
}

#modalEditarOrdenesNewLabs .fila-formulario {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: end;
}

#modalEditarOrdenesNewLabs .fila-formulario .form-group {
    margin-bottom: 0;
}
</style>

<div class="modal fade" id="modalEditarOrdenesNewLabs" tabindex="-1" role="dialog"
    aria-labelledby="modalEditarOrdenesNewLabsLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl" role="document">

        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">

                <h5 class="modal-title" id="modalEditarOrdenesNewLabsLabel">

                    Editar Ordenes Imagenes

                </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <!-- BODY -->
            <div class="modal-body">

                <!-- NUMERO -->
                <div class="row mb-3">

                    <div class="col-md-3">

                        <label># de Orden</label>

                        <input id="nuevo-num-new-laboratorio" disabled class="form-control">

                    </div>

                </div>

                <!-- FORMULARIO EN UNA SOLA FILA -->
                <div class="fila-formulario">

                    <!-- EXAMEN -->
                    <div class="form-group flex-fill" style="min-width:250px;">

                        <label>Tipo de Orden Laboratorio</label>

                        <select id="new-laboratorio-modal" class="form-control">

                            <option value="0">
                                Seleccione Imagen
                            </option>

                        </select>

                    </div>

                    <!-- JUSTIFICACION -->
                    <div class="form-group flex-fill" style="min-width:250px;">

                        <label>Justificación</label>

                        <input id="new-editar-justificacion" class="form-control">

                    </div>

                    <!-- RESUMEN -->
                    <div class="form-group flex-fill" style="min-width:250px;">

                        <label>Resumen</label>

                        <input id="new-editar-resumen" class="form-control">

                    </div>

                    <!-- BOTON -->
                    <div class="form-group">

                        <button type="button" class="btn btn-primary" id="agg-orden-labs-new">

                            <i class="fa fa-plus mr-1"></i>
                            Agregar Examen

                        </button>

                    </div>

                </div>

                <!-- TABLA -->
                <div class="row mt-4">

                    <div class="col-12 table-responsive">

                        <table class="table table-striped table-bordered" id="orden-lab-tabla-new">

                            <thead>

                                <tr>

                                    <th>Codigo</th>

                                    <th>
                                        Justificacion - Motivo Solicitud
                                    </th>

                                    <th>Resumen Clinico</th>

                                    <th width="120">
                                        Eliminar
                                    </th>

                                </tr>

                            </thead>

                            <tbody id="orden-cli-e-new">

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-dismiss="modal">

                    Cerrar

                </button>

                <button type="button" class="btn btn-primary" id="guardarEdicionOrdenNew">

                    <i class="fa fa-save mr-1"></i>
                    Guardar Cambios

                </button>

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

<script src="<?= BASE ?>views/dist/js/scripts/atenderCitas5.js?ver=1.1.1.12"></script>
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
        const valorGuardado = localStorage.getItem(key(id));
        if (valorGuardado) {
            textarea.value = valorGuardado;
        }

        // Guardar en localStorage al escribir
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





<script>
document.addEventListener("DOMContentLoaded", function() {

    // Función para crear cada diente con su SVG y bloque de carillas
    function crearDiente(numero) {
        let diente = document.createElement("div");
        diente.classList.add("diente");
        diente.dataset.numero = numero; // Asociamos el número del diente
        diente.innerHTML = `
        <div class="diente-numero">${numero}</div>
        <svg viewBox="0 0 50 50">
            <polygon class="cara vestibular" points="10,5 40,5 35,15 15,15" data-cara="vestibular" />
            <polygon class="cara lingual" points="10,45 40,45 35,35 15,35" data-cara="lingual" />
            <polygon class="cara mesial" points="10,5 15,15 15,35 10,45" data-cara="mesial" />
            <polygon class="cara distal" points="40,5 35,15 35,35 40,45" data-cara="distal" />
            <polygon class="cara oclusal" points="15,15 35,15 35,35 15,35" data-cara="oclusal" />
        </svg>
        <div class="carillas">
            <div class="carilla" data-etiqueta="A" data-diente="${numero}">A</div>
            <div class="carilla" data-etiqueta="C" data-diente="${numero}">C</div>
            <div class="carilla" data-etiqueta="EX" data-diente="${numero}">EX</div>
            <div class="carilla" data-etiqueta="EM" data-diente="${numero}">EM</div>
            <div class="carilla" data-etiqueta="SLL" data-diente="${numero}">SLL</div>
            <div class="carilla" data-etiqueta="RX" data-diente="${numero}">RX</div>
        </div>`;

        // Eventos para las caras
        diente.querySelectorAll(".cara").forEach(cara => {
            cara.addEventListener("click", function(event) {
                event.stopPropagation();
                cara.classList.toggle("seleccionado");
            });
        });

        // Eventos para las carillas
        // Eventos para las carillas
        diente.querySelectorAll(".carilla").forEach(carilla => {
            carilla.addEventListener("click", function(event) {
                event.stopPropagation();

                // Deseleccionar todas las carillas de todos los dientes
                document.querySelectorAll(".carilla").forEach(c => c.classList.remove(
                    "seleccionado"));

                // Seleccionar la nueva carilla
                carilla.classList.add("seleccionado");

                // Obtener el número de diente y la etiqueta de la carilla seleccionada
                let numeroDiente = carilla.dataset.diente;
                let etiqueta = carilla.dataset.etiqueta;

                // Mostrar el modal con el número de diente y el estado seleccionado
                $('#modalCarilla').modal('show');

                // Llenar los inputs del modal con el número de diente y el estado de la carilla
                $('#numeroDiente').val(numeroDiente);
                $('#estadoCarilla').val(etiqueta);

                // Llamar a la función del archivo externo
                guardar_elementocomponente();
            });
        });



        return diente;
    }


    // Ejemplo de creación de dientes:
    // Para dentición permanente (adultos)
    const adultos = {
        superiorIzq: ["18", "17", "16", "15", "14", "13", "12", "11"],
        superiorDer: ["21", "22", "23", "24", "25", "26", "27", "28"],
        inferiorIzq: ["48", "47", "46", "45", "44", "43", "42", "41"],
        inferiorDer: ["31", "32", "33", "34", "35", "36", "37", "38"]
    };

    // Para dentición primaria (niños)
    const ninos = {
        superiorIzq: ["55", "54", "53", "52", "51"],
        superiorDer: ["61", "62", "63", "64", "65"],
        inferiorIzq: ["85", "84", "83", "82", "81"],
        inferiorDer: ["71", "72", "73", "74", "75"]
    };

    // Función auxiliar para cargar dientes en un contenedor específico
    function cargarDientes(contenedorId, listaNumeros) {
        const contenedor = document.getElementById(contenedorId);
        listaNumeros.forEach(num => contenedor.appendChild(crearDiente(num)));
    }

    // Cargar en las secciones de dentición permanente
    cargarDientes("odontograma-adultos-superior-izq", adultos.superiorIzq);
    cargarDientes("odontograma-adultos-superior-der", adultos.superiorDer);
    cargarDientes("odontograma-adultos-inferior-izq", adultos.inferiorIzq);
    cargarDientes("odontograma-adultos-inferior-der", adultos.inferiorDer);

    // Cargar en las secciones de dentición primaria
    cargarDientes("odontograma-ninos-superior-izq", ninos.superiorIzq);
    cargarDientes("odontograma-ninos-superior-der", ninos.superiorDer);
    cargarDientes("odontograma-ninos-inferior-izq", ninos.inferiorIzq);
    cargarDientes("odontograma-ninos-inferior-der", ninos.inferiorDer);

});
</script>


<script>
$(document).ready(function() {
    $('.cara').on('click', function() {
        // Resetear selección previa
        $('.cara').removeClass('seleccionado');

        let diente = $(this).closest('.diente').data('numero');
        let cara = $(this).data('cara');

        $('#dienteSeleccionado').val(diente);
        $('#caraSeleccionada').val(cara);

        // Marcar la cara actual como seleccionada
        $(this).addClass('seleccionado');

        $('#modalTratamiento').modal('show');
    });

    $('#agregarTratamiento').on('click', function() {
        let diente = $('#dienteSeleccionado').val();
        let cara = $('#caraSeleccionada').val();
        let tratamiento = $('#tratamiento').val();
        let estado = $('#estadoTratamiento').val();
        let fecha = new Date().toISOString().split('T')[0];

        let colorClass = "";
        if (estado === "Por hacerse") {
            colorClass = "estado-por-hacer";
        } else if (estado === "Encontrado") {
            colorClass = "estado-encontrado";
        } else if (estado === "Realizado") {
            colorClass = "estado-realizado";
        }

        // Aplicar el color del estado
        $('.diente[data-numero="' + diente + '"] .cara[data-cara="' + cara + '"]')
            .removeClass("seleccionado") // Eliminar la clase de selección
            .addClass(colorClass); // Agregar la clase correspondiente

        // Agregar a la tabla
        let nuevaFila = `<tr>
            <td>${diente}</td>
            <td>${cara}</td>
            <td>${tratamiento}</td>
            <td>${estado}</td>
            <td>${fecha}</td>
        </tr>`;

        $('#tablaTratamientos tbody').append(nuevaFila);
        $('#modalTratamiento').modal('hide');
    });

    // Resetear valores cuando se cierra el modal
    $('#modalTratamiento').on('hidden.bs.modal', function() {
        $('#dienteSeleccionado').val('');
        $('#caraSeleccionada').val('');
        $('.cara').removeClass('seleccionado'); // Quitar selección al cerrar el modal
    });
});
</script>
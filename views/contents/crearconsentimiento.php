<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Consentimiento Informado </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Consentimiento Informado</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Consentimiento informado para:
                </label>

                <input type="text" class="form-control" id="c-informadopara" required>
            </div>


            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Servicio:
                </label>

                <input type="text" class="form-control" id="c-servicio" required>
            </div>


        
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Diagnostico CIE-10
                </label>

                <select class="form-control" id="c-diagnostico">

                </select>
            </div>

    
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Nombre del procedimiento recomendado
                </label>

                <input type="text" class="form-control" id="c-procedimiento" required>
            </div>

        
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    En que consiste:
                </label>

                <input type="text" class="form-control" id="c-consiste" required>
            </div>

        
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Como se realiza:
                </label>

                <input type="text" class="form-control" id="c-realiza" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Grafico
                </label>

                <input type="file" class="form-control" id="c-grafico" required>
            </div>

          
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Duracion estimada de la intervencion:
                </label>

                <input type="text" class="form-control" id="c-duracion" required>
            </div>

        
            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Beneficios del procedimiento:
                </label>

                <input type="text" class="form-control" id="c-beneficios" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Riesgos frecuentes (Pocos graves):
                </label>

                <input type="text" class="form-control" id="c-riesgosfrecuentes" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Riesgos poco frecuentes (graves):
                </label>

                <input type="text" class="form-control" id="c-riesgosgraves" required>
            </div>


            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    DE EXISTIR, ESCRIBA LOS RIESGOS ESPECÍFICOS
                    RELACIONADOS CON EL PACIENTE
                    (edad, estado de salud, creencias, valores, etc):

                </label>

                <input type="text" class="form-control" id="c-riesgosespecificos" required>
            </div>


            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Alternativas al procedimiento

                </label>

                <input type="text" class="form-control" id="c-alternativas" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Descripcion del manejo posterior al procedimiento

                </label>

                <input type="text" class="form-control" id="c-descripcion" required>
            </div>


            <div class="col-md-6 mb-3">
                <label class="font-weight-bold">
                    Consecuencias posibles si no se reliza el procedimiento
                </label>

                <input type="text" class="form-control" id="c-consecuencia" required>
            </div>



        </div>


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

<script src="<?= BASE ?>views/dist/js/scripts/crearconsentimiento.js?ver=1.1.1.3"></script>
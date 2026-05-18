<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Usuario </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Cambiar contraseña</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <form class="form-horizontal" id="editar-usuario"
            enctype="multipart/form-data">
            <div class="row">
                <div class="col-6">

                    <input type="hidden" name="" id="id-usuario">

                    <label for="persona-nombres" class="col-sm-4 col-form-label">Contraseña</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control form-control-sm  danger" id="editar-contra1" name="nombres">
                    </div>

                    <br>

                    <div class=" ">

                        <button type="submit" class="btn btn-primary"><i
                                class="fas fa-save mr-2"></i>Guardar</button>
                    </div>
                </div>


        </form>



    </div>
</div>
</div>
</div>


<script src="<?= BASE ?>views/dist/js/scripts/peticionJWT.js"></script>

<script src="<?= BASE ?>views/dist/js/scripts/cambiarpassword.js?ver=1.1.1.2"> </script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
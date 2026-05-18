<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE ?>views/dist/login_v3/fonts/icomoon/style.css">

    <link rel="stylesheet" href="<?= BASE ?>views/dist/login_v3/css/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= BASE ?>views/dist/login_v3/css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="<?= BASE ?>views/dist/login_v3/css/style.css">

    <title>Login #7</title>
  </head>
  <body>
  

  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="<?= BASE ?>views/dist/img/oncosalinas.png" alt="Image" class="img-fluid" style="margin-top: 190px">
        </div>
        <div class="col-md-6 contents">
          <br>
          <br>
          <br>
          <br>
          <div class="row justify-content-center">
            <div class="col-md-8">
              <div class="mb-4">
             <h3 class="text-center" style="font-family: Georgia, serif;"><?=NOMBRE_EMPRESA ?></h3>
              <p class="mb-4 text-center">Iniciar Sesion</p>
            </div>
            <form>
              <div class="form-group first">
                <label for="username">Ingrese su usuario</label>
                <input type="text" class="form-control solo-letras" id="usuario">

              </div>
           
              <div class="form-group last mb-4">
                <label for="password">Ingrese su contraseña</label>
                <input type="password" class="form-control" id="password">
                
              </div>
              <br>
              <div class="d-flex mb-5 align-items-center">
                <label class="control control--checkbox mb-0"><span class="caption">Recordar siempre</span>
                  <input type="checkbox" checked="checked"/>
                  <div class="control__indicator"></div>
                </label>
                <span class="ml-auto"><a class="forgot-pass">Olvido su contraseña?</a></span>  
              </div>
              <br>

              <input type="button" id="btn-loguear" value="Iniciar Sesion" style=" background-color: #034f99;" class="btn btn-block btn-secondary">

             <!--  <span class="d-block text-left my-4 text-muted">&mdash; Iniciar sesion con &mdash;</span> -->
              
             <div class="social-login">
               <!--  <a  class="facebook">
                  <span class="icon-facebook mr-3"></span> 
                </a>
                <a  class="twitter">
                  <span class="icon-twitter mr-3"></span> 
                </a>
                <a  class="google">
                  <span class="icon-google mr-3"></span> 
                </a> -->
              </div> 
            </form>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  
    <script src="<?= BASE ?>views/dist/login_v3/js/jquery-3.3.1.min.js"></script>
    <script src="<?= BASE ?>views/dist/login_v3/js/popper.min.js"></script>
    <script src="<?= BASE ?>views/dist/login_v3/js/bootstrap.min.js"></script>
    <script src="<?= BASE ?>views/dist/login_v3/js/main.js"></script>

  </body>
  <script src="<?=BASE?>views/dist/js/scripts/login.js?ver=1.1.1.3"></script>
  </html>
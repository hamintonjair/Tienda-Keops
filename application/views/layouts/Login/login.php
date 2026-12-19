<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="shortcut icon" href="<?php echo base_url(); ?>favicon.png">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/Template/Admin/css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/<?php echo base_url(); ?>assets/Template/Cliente/assets2/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.css">
    <title>Login - Dashboard</title>
  </head>
  <body>
    <section class="material-half-bg">
      <div class="cover"></div>
    </section>
    <section class="login-content">
      <div class="login-main">
        <div class="logo">
          <h1>Login- Tienda Virtual</h1>
        </div>
        <div class="login-box">
      <div id="divLoading" >
          <div>
            <img src="<?php echo base_url(); ?>assets/Template/Admin/images/loading.svg" alt="Loading">
          </div>
        </div>            
        <form class="login-form" name="formLogin" id="formLogin" action="">
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>INICIAR SESIÓN</h3>           
          <div class="form-group">
            <label class="control-label">USUARIO</label>
            <input id="txtEmail" class="form-control" type="text" name="txtEmail" placeholder="Email" value="prueba@gmail.com" autofocus>
          </div>
          <div class="form-group">
            <label class="control-label">CONTRASEÑA</label>
            <div class="input-group">
              <input id="txtPassword" class="form-control" type="password" name="txtPassword" placeholder="Password" value="123456">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" id="btnTogglePass" title="Mostrar/ocultar contraseña" style="border-color:#ced4da;">
                  <i class="fa fa-eye" id="iconTogglePass"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="alert alert-info py-1 px-2 text-center mb-2" style="font-size:12px;">
            <strong>Demo Admin:</strong> <code>prueba@gmail.com</code> &middot; <code>123456</code>
          </div>
          <div class="form-group">
            <div class="utility">             
              <p class="semibold-text mb-2"><a href="#" data-toggle="flip" style="color:#d9741d;">¿Olvidaste contraseña?</a></p>
            </div>
          </div>
          <div id="alertLogin" class="text-center"></div>
          <div class="form-group btn-container mb-2">
            <button type="submit" class="btn btn-primary btn-block" style="background:#d9741d;border-color:#d9741d;"><i class="fa fa-sign-in-alt"></i> INICIAR SESIÓN</button>           
          </div>
          <div class="text-center mt-2" style="font-size:13px;">
            <span class="text-muted">¿Eres cliente nuevo?</span>
            <a href="<?php echo base_url(); ?>tienda/crearCuenta" style="color:#d9741d;font-weight:600;text-decoration:underline;">Crear cuenta</a>
          </div>              
        </form class="forget-form">        
        <form class="forget-form" id="formRecetPass" name="formRecetPass" action="">
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-lock"></i>¿Olvidaste contraseña?</h3>
          <div class="form-group">
            <label class="control-label">EMAIL</label>
            <input id="txtEmailReset" name="txtEmailReset" class="form-control" type="email" placeholder="Email">
          </div>
          <div class="form-group btn-container">
            <button type="submit" class="btn btn-info btn-block"><i class="fa fa-unlock fa-lg fa-fw"></i>REINICIAR</button>
          </div>
          <div class="form-group mt-3">
            <p class="semibold-text mb-0"><a href="#" data-toggle="flip"><i class="fa fa-angle-left fa-fw"></i> Iniciar sesión</a></p>
          </div>
            
        </form>
      </div>
      </div>
      <footer class="login-footer text-center">
        Copyright &copy; <?php echo date("Y"); ?> Todos los derechos reservados •
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" style="color:#111;text-decoration:underline;font-weight:bold;">Developer Jojama — Visite mi página web</a>
      </footer>
    </section>
    <!-- Essential javascripts for application to work-->
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/jquery-3.3.1.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/fontawesome.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/pace.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_login.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.js"></script>
    <script type="text/javascript">
      // Login Page Flipbox control
      $('.login-content [data-toggle="flip"]').click(function() {
      	$('.login-box').toggleClass('flipped');
      	return false;
      });
      // Toggle mostrar/ocultar contraseña
      var btnTogglePass = document.getElementById('btnTogglePass');
      if (btnTogglePass) {
        btnTogglePass.addEventListener('click', function() {
          var inp = document.getElementById('txtPassword');
          var ico = document.getElementById('iconTogglePass');
          if (!inp) return;
          if (inp.type === 'password') {
            inp.type = 'text';
            if (ico) { ico.classList.remove('fa-eye'); ico.classList.add('fa-eye-slash'); }
          } else {
            inp.type = 'password';
            if (ico) { ico.classList.remove('fa-eye-slash'); ico.classList.add('fa-eye'); }
          }
        });
      }
    </script>
  </body>

  <style>
    .login-content {
      min-height: 100vh !important;
      display: flex !important;
      flex-direction: column !important;
      justify-content: space-between !important;
      align-items: center !important;
      padding: 32px 15px 16px !important;
    }
    .login-main {
      flex: 1 0 auto;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 100%;
    }
    .login-footer {
      flex-shrink: 0;
      width: 100%;
      padding: 18px 10px 4px;
      font-size: 12px;
      color: #111;
    }
    .login-content .login-box {
      min-height: 495px !important;
    }
    #divLoading{
      position: absolute;
      top: 0;
      width: 100%;
      height: 100%;    
      display: flex;
      justify-content: center;
      align-items: center;
      background: rgba(254,254,255, .65);
      z-index: 1;
      display: none;
     }
     #divLoading img{
      width: 50px;
      height: 50px;
     }
  </style>
</html>
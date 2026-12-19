

    <main class="app-content">
      <div class="row user">
        <div class="col-md-12">
          <div class="profile">
            <div class="info"><img class="user-img" src="<?=$url['url_logo']?>">         
              <h4>Logo actual de la empresa</h4>
              
            </div>
            <div class="cover-image"></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tile p-0">
            <ul class="nav flex-column nav-tabs user-tabs">
              <li class="nav-item"><a class="nav-link active" href="#user-timeline" data-toggle="tab">Datos de la empresa</a></li>
              <li class="nav-item"><a class="nav-link" href="#user-settings" data-toggle="tab">Datos Paypal</a></li>
              <li class="nav-item"><a class="nav-link" href="#mail-settings" data-toggle="tab">Configuración de Correo</a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-9">
          <div class="tab-content">
            <div class="tab-pane active" id="user-timeline">
              <div class="timeline-post">
                <div class="post-media">
                  <div class="content">
                    <h5>DATOS DE LA EMPRESA <button class="btn btn-sm btn-info" type="button" onclick="openModalConfiguracion();"><i class="fas fa-pencil-alt" ></i></button></h5>                               
                  </div>
                </div>
                <div class="table-responsive">
                <table class="table table-bordered">
                    <body>                       
                        <tr>
                            <td>Nombres:</td>
                            <td><?= $empresa['empresa'][0]->empresa;?></td>
                        </tr>
                        <tr>
                            <td>Dirección:</td>
                            <td><?= $empresa['empresa'][0]->direccion;?></td>
                        </tr>
                        <tr>
                            <td>Teléfono:</td>
                            <td><?= $empresa['empresa'][0]->telefono;?></td>
                        </tr>
                        <tr>
                            <td>Whatsapp:</td>
                            <td><?= $empresa['empresa'][0]->whatsapp;?></td>
                        </tr>      
                        <tr>
                            <td>Email (empresa):</td>
                            <td><?= $empresa['empresa'][0]->email_empresa;?></td>
                        </tr>
                        <tr>
                            <td>Email (pedido):</td>
                            <td><?= $empresa['empresa'][0]->email_pedido;?></td>
                        </tr>
                        <tr>
                            <td>Email (suscripción):</td>
                            <td><?= $empresa['empresa'][0]->email_suscripcion;?></td>
                        </tr>
                        <tr>
                            <td>Email (contacto):</td>
                            <td><?= $empresa['empresa'][0]->email_contacto;?></td>
                        </tr>
                        <tr>
                            <td>Email (remitente):</td>
                            <td><?= $empresa['empresa'][0]->email_remitente;?></td>
                        </tr> 
                        <tr>
                            <td>Pagina web:</td>
                            <td><?= $empresa['empresa'][0]->web_empresa;?></td>
                        </tr>
                        <tr>
                            <td>Remitente:</td>
                            <td><?= $empresa['empresa'][0]->remitente;?></td>
                        </tr>
                        <tr>
                            <td>Descripción:</td>
                            <td><?= $empresa['empresa'][0]->descripcion;?></td>
                        </tr>  
                        <tr>
                            <td>Nombre tienda:</td>
                            <td><?= $empresa['empresa'][0]->nombre_tienda;?></td>
                        </tr>
                        <tr>
                            <td>Costo envío USD:</td>
                            <td><?= $empresa['empresa'][0]->costo_evio;?></td>
                        </tr>
                        <tr>
                            <td>Costo envío $:</td>
                            <td><?= $empresa['empresa'][0]->costo_envioP;?></td>
                        </tr>
                        <tr>
                            <td>Facebook:</td>
                            <td><?= $empresa['empresa'][0]->facebook;?></td>
                        </tr>    
                        <tr>
                            <td>Instagram:</td>
                            <td><?= $empresa['empresa'][0]->instagram;?></td>
                        </tr>
                        <tr>
                            <td>Linkedin:</td>
                            <td><?= $empresa['empresa'][0]->linkedin;?></td>
                        </tr>  
                        <tr>
                            <td>Twitter:</td>
                            <td><?= $empresa['empresa'][0]->twitter;?></td>
                        </tr>                            
                    </body>

                </table>
                </div>
              </div>
            </div>
            
            <div class="tab-pane fade" id="user-settings">                                             
                 <div class="timeline-post">
                    <div class="post-media">
                        <div class="content">
                            <h5>DATOS PAYPAL</h5>                
                        </div>
                        </div>
                        <div class="table-responsive">
                        <table class="table table-bordered">
                            <body>
                                <tr>
                                    <td style="width:150px;">Url paypal:</td>
                                    <td><?= $empresa['empresa'][0]->urlpaypal;?></td>
                                </tr>
                                <tr>
                                    <td>Idcliente paypal:</td>
                                    <td><?= $empresa['empresa'][0]->idcliente_paypal;?></td>
                                </tr>
                                <tr>
                                    <td>Secret paypal:</td>
                                    <td><?= $empresa['empresa'][0]->secret_paypal;?></td>
                                </tr>
                                                                
                            </body>
                        </table>
                    </div>            
                </div>  
            </div>

            <?php
              $empRow = $empresa['empresa'][0];
              $listaCorreos = isset($mailAccounts) ? $mailAccounts : array();
            ?>
            <div class="tab-pane fade" id="mail-settings">
              <div class="timeline-post">
                <div class="post-media">
                  <div class="content">
                    <h5>CUENTAS DE CORREO CONFIGURADAS</h5>
                    <p class="text-muted small mb-0">Puedes guardar varias cuentas (Brevo, Resend o SMTP), elegir cuál es la <strong>predeterminada</strong> o eliminar las que no uses.</p>
                  </div>
                </div>

                <div class="table-responsive mt-3">
                  <table class="table table-bordered table-hover table-sm">
                    <thead class="thead-light">
                      <tr>
                        <th>Nombre</th>
                        <th>Método</th>
                        <th>Remitente / Usuario</th>
                        <th>Estado</th>
                        <th style="width:210px;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (empty($listaCorreos)) { ?>
                        <tr>
                          <td colspan="5" class="text-center text-muted py-3">Aún no hay cuentas de correo configuradas. Agrega una abajo.</td>
                        </tr>
                      <?php } else { foreach ($listaCorreos as $mc) { ?>
                        <tr>
                          <td><strong><?= htmlspecialchars($mc->nombre, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                          <td><span class="badge badge-info text-uppercase"><?= htmlspecialchars($mc->mail_driver, ENT_QUOTES, 'UTF-8'); ?></span></td>
                          <td><?= htmlspecialchars($mc->smtp_user, ENT_QUOTES, 'UTF-8'); ?></td>
                          <td>
                            <?php if (!empty($mc->predeterminado)) { ?>
                              <span class="badge badge-success"><i class="fa fa-check"></i> Predeterminado</span>
                            <?php } else { ?>
                              <span class="badge badge-secondary">Secundario</span>
                            <?php } ?>
                          </td>
                          <td>
                            <?php if (empty($mc->predeterminado)) { ?>
                              <button type="button" class="btn btn-sm btn-outline-success btn-set-default-mail" data-id="<?= $mc->id; ?>">
                                <i class="fa fa-star"></i> Predeterminar
                              </button>
                            <?php } ?>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-mail" data-id="<?= $mc->id; ?>">
                              <i class="fa fa-trash"></i> Eliminar
                            </button>
                          </td>
                        </tr>
                      <?php } } ?>
                    </tbody>
                  </table>
                </div>

                <hr>
                <h6 class="font-weight-bold mb-2"><i class="fa fa-plus-circle" style="color:#d9741d;"></i> Agregar nueva cuenta de correo</h6>
                <form id="formMailConfig" class="mt-2">
                  <div class="form-row">
                    <div class="form-group col-md-4">
                      <label for="nombre_cuenta">Nombre identificador</label>
                      <input type="text" id="nombre_cuenta" name="nombre_cuenta" class="form-control" placeholder="Ej: Brevo Producción, Resend, Gmail">
                    </div>
                    <div class="form-group col-md-4">
                      <label for="mail_driver">Método de envío</label>
                      <select id="mail_driver" name="mail_driver" class="form-control">
                        <option value="brevo">Brevo API (HTTPS - Gratis 300/día)</option>
                        <option value="resend">Resend API (HTTPS - Gratis 3.000/mes)</option>
                        <option value="smtp">SMTP (Gmail / cPanel / VPS)</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 smtp-only-field">
                      <label for="smtp_host">Host SMTP</label>
                      <input type="text" id="smtp_host" name="smtp_host" class="form-control" value="smtp.gmail.com" placeholder="smtp.gmail.com">
                    </div>
                  </div>
                  <div class="form-row smtp-only-field">
                    <div class="form-group col-md-3">
                      <label for="smtp_port">Puerto</label>
                      <input type="text" id="smtp_port" name="smtp_port" class="form-control" value="465" placeholder="465">
                    </div>
                    <div class="form-group col-md-3">
                      <label for="smtp_crypto">Seguridad</label>
                      <select id="smtp_crypto" name="smtp_crypto" class="form-control">
                        <option value="ssl">SSL</option>
                        <option value="tls">TLS</option>
                        <option value="">Ninguna</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="smtp_user" id="lblSmtpUser">Correo remitente verificado</label>
                      <input type="text" id="smtp_user" name="smtp_user" class="form-control" placeholder="tucorreo@gmail.com" required>
                      <small id="helpSmtpUser" class="form-text text-muted">En Brevo usa tu correo personal verificado (ej. <code>jairjomena@gmail.com</code>), NO <code>@smtp-brevo.com</code>.</small>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="smtp_pass" id="lblSmtpPass">API Key / Contraseña de aplicación</label>
                      <input type="password" id="smtp_pass" name="smtp_pass" class="form-control" placeholder="Pegar API Key o App Password" required>
                    </div>
                  </div>
                  <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="predeterminado" name="predeterminado" value="1" checked>
                    <label class="form-check-label" for="predeterminado">Establecer esta cuenta como predeterminada</label>
                  </div>
                  <button type="submit" class="btn btn-primary" style="background:#d9741d;border-color:#d9741d;">
                    <i class="fa fa-save"></i> Guardar cuenta de correo
                  </button>
                </form>

                <hr>
                <div class="form-row align-items-end">
                  <div class="form-group col-md-6 mb-0">
                    <label for="email_prueba">Enviar correo de prueba (usa la cuenta predeterminada) a:</label>
                    <input type="email" id="email_prueba" class="form-control" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($empRow->email_empresa, ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="form-group col-md-4 mb-0">
                    <button type="button" id="btnTestMail" class="btn btn-info">
                      <i class="fa fa-paper-plane"></i> Probar envío
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
              var driverSel = document.getElementById('mail_driver');
              function toggleMailFields() {
                if (!driverSel) return;
                var d = driverSel.value;
                var isSmtp = d === 'smtp';
                document.querySelectorAll('.smtp-only-field').forEach(function(el) {
                  el.style.display = isSmtp ? '' : 'none';
                });
                var lblPass = document.getElementById('lblSmtpPass');
                var lblUser = document.getElementById('lblSmtpUser');
                var helpUser = document.getElementById('helpSmtpUser');
                if (lblUser) lblUser.textContent = isSmtp ? 'Usuario SMTP / Correo' : 'Correo remitente verificado';
                if (lblPass) lblPass.textContent = isSmtp ? 'Contraseña de aplicación SMTP' : 'API Key (' + d.toUpperCase() + ')';
                if (helpUser) {
                  if (d === 'brevo') helpUser.innerHTML = 'En Brevo usa tu correo personal verificado (ej. <code>jairjomena@gmail.com</code>), NO <code>@smtp-brevo.com</code>.';
                  else if (d === 'resend') helpUser.innerHTML = 'En modo prueba usa <code>onboarding@resend.dev</code> o un correo de tu dominio verificado.';
                  else helpUser.innerHTML = 'Correo con el que inicias sesión en el servidor SMTP.';
                }
              }
              if (driverSel) {
                driverSel.addEventListener('change', toggleMailFields);
                toggleMailFields();
              }

              var frmMail = document.getElementById('formMailConfig');
              if (frmMail) {
                frmMail.addEventListener('submit', function(e) {
                  e.preventDefault();
                  var fd = new FormData(frmMail);
                  fetch('<?= base_url(); ?>Configuracion/putMailConfig', { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                      Swal.fire({ icon: res.status ? 'success' : 'error', title: res.status ? 'Guardado' : 'Error', text: res.msg });
                      if (res.status) setTimeout(function(){ window.location.reload(); }, 1000);
                    })
                    .catch(function() {
                      Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo guardar la cuenta.' });
                    });
                });
              }

              document.querySelectorAll('.btn-set-default-mail').forEach(function(btn) {
                btn.addEventListener('click', function() {
                  var fd = new FormData();
                  fd.append('id', this.getAttribute('data-id'));
                  fetch('<?= base_url(); ?>Configuracion/setDefaultMail', { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                      Swal.fire({ icon: res.status ? 'success' : 'error', title: res.status ? 'Actualizado' : 'Error', text: res.msg });
                      if (res.status) setTimeout(function(){ window.location.reload(); }, 900);
                    });
                });
              });

              document.querySelectorAll('.btn-delete-mail').forEach(function(btn) {
                btn.addEventListener('click', function() {
                  var id = this.getAttribute('data-id');
                  Swal.fire({
                    title: '¿Eliminar esta cuenta de correo?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d9741d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                  }).then(function(result) {
                    if (!result.isConfirmed) return;
                    var fd = new FormData();
                    fd.append('id', id);
                    fetch('<?= base_url(); ?>Configuracion/deleteMailAccount', { method: 'POST', body: fd })
                      .then(function(r) { return r.json(); })
                      .then(function(res) {
                        Swal.fire({ icon: res.status ? 'success' : 'error', title: res.status ? 'Eliminada' : 'Error', text: res.msg });
                        if (res.status) setTimeout(function(){ window.location.reload(); }, 900);
                      });
                  });
                });
              });

              var btnTest = document.getElementById('btnTestMail');
              if (btnTest) {
                btnTest.addEventListener('click', function() {
                  var email = (document.getElementById('email_prueba').value || '').trim();
                  var fd = new FormData();
                  fd.append('email_prueba', email);
                  btnTest.disabled = true;
                  fetch('<?= base_url(); ?>Configuracion/testMailConfig', { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                      Swal.fire({ icon: res.status ? 'success' : 'error', title: res.status ? '¡Enviado!' : 'Aviso', text: res.msg });
                    })
                    .catch(function() {
                      Swal.fire({ icon: 'error', title: 'Error', text: 'Error al probar el envío de correo.' });
                    })
                    .finally(function() { btnTest.disabled = false; });
                });
              }
            });
            </script>
         </div>
      </div>

              <!-- Modal insert -->
      <div class="modal fade" id="modalFormConfiguracion" tabindex="-1" role="dialog"  aria-hidden="true">
           <div class="modal-dialog modal-xl">|
             <div class="modal-content">
               <div class="modal-header headerRegister">
                 <h5 class="modal-title" id="titleModal">Datos de la empresa</h5>
                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                   <span aria-hidden="true">&times;</span>
                 </button>
               </div>
               <div class="modal-body">
                 <div class="tile">
                    <form  id="formConfiguracion" name="formConfiguracion" class="form-horizontal" method="post" >
                       <input type="hidden" id="idConfiguracion" name="idConfiguracion" value ="<?= $empresa['empresa'][0]->id;?>">                     
                       <input type="hidden" id="foto_actual" name="foto_actual" value="<?= $empresa['empresa'][0]->logo;?>">
                       <input type="hidden" id="foto_remove" name="foto_remove" value="0">
                       <p class="text-primary">Los campos con asterisco (<font color="red">*</font>) son obligatorios."</p>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                               <label class="control-label">Nombre (empresa)<font color="red">*</font></label>
                               <input type="text" class="form-control valid validText" id="Nombre" name="Nombre" placeholder="Empresa" value="<?= $empresa['empresa'][0]->empresa;?>"  required="">
                            </div>                                                                     
                            <div class="form-group col-md-4">
                               <label for="txt">Direccion <font color="red">*</font></label>
                               <input type="text" class="form-control  " id="Direccion" name="Direccion"  placeholder="Direccion" value="<?= $empresa['empresa'][0]->direccion;?>"  required="">
                            </div>                                           
                            <div class="form-group col-md-2">
                               <label for="txt">Teléfono <font color="red">*</font></label>
                               <input type="text" class="form-control" id="Telefono" name="Telefono"  valid validText placeholder="+(57)3126843729" maxlength="15"value="<?= $empresa['empresa'][0]->telefono;?>" required="">
                            </div>                          
                            <div class="form-group col-md-2">
                               <label for="txt">Whatsapp <font color="red">*</font></label>
                               <input type="text"  class="form-control" id="Whatsapp" name="Whatsapp" value="<?= $empresa['empresa'][0]->whatsapp;?>" placeholder="+573126843729" maxlength="13" required="">
                            </div> 
                        </div>  
                         <div class="form-row">                                                         
                           <div class="form-group col-md-4">
                            <label for="txt">Email (empresa)(<font color="red">*</font>)</label>
                                <input type="text" class="form-control valid validEmail" id="EmailEmpresa" name="EmailEmpresa" placeholder="E-mail" value="<?= $empresa['empresa'][0]->email_empresa;?>"required="">
                            </div>                         
                            <div class="form-group col-md-4">
                               <label for="txt">Email (pedido) <font color="red">*</font></label>
                               <input type="text" class="form-control valid validEmail" id="EmailPedido" name="EmailPedido" placeholder="E-mail" value="<?= $empresa['empresa'][0]->email_pedido;?>"required="">
                            </div>                          
                            <div class="form-group col-md-4">
                               <label for="txt">Email (suscripcion) <font color="red">*</font></label>
                               <input type="text" class="form-control valid validEmail" id="EmailSucripcion" placeholder="E-mail" name="EmailSucripcion" value="<?= $empresa['empresa'][0]->email_suscripcion;?>"required="">
                            </div>  
                        </div>     
                        <div class="form-row">                                                        
                           <div class="form-group col-md-4">
                            <label for="txt">Email (contacto)(<font color="red">*</font>)</label>
                                <input type="text" class="form-control valid validEmail" id="EmailContacto" name="EmailContacto" placeholder="E-mail" value="<?= $empresa['empresa'][0]->email_contacto;?>"required="">
                            </div>                
                            <div class="form-group col-md-4">
                            <label for="txt">Email (remitente)(<font color="red">*</font>)</label>
                                <input type="text" class="form-control valid validEmail" id="EmailRemitente" placeholder="E-mail" name="EmailRemitente"  value="<?= $empresa['empresa'][0]->email_remitente;?>"required="E-mail">
                            </div> 
                            <div class="form-group col-md-4">
                               <label class="control-label">Página web</label>
                               <input type="text" class="form-control " id="PaginaWeb" name="PaginaWeb" value="<?= $empresa['empresa'][0]->web_empresa;?>"placeholder="www.mipagina.com" maxlength="30">
                            </div>  
                        </div>    
                        <div class="form-row">                 
                            <div class="form-group col-md-4">
                               <label for="txt">Nombre (remitente) <font color="red">*</font></label>
                               <input type="text" class="form-control valid validText" id="Remitente" name="Remitente" placeholder="Tienda virtual" value="<?= $empresa['empresa'][0]->remitente;?>"required="">
                            </div>                                        
                           <div class="form-group col-md-4">
                            <label for="txt">Descripción(<font color="red">*</font>)</label>
                                <input type="text" class="form-control " id="Descripcion" name="Descripcion" placeholder="La mejor tienda en línea" value="<?= $empresa['empresa'][0]->descripcion;?>"required="">
                            </div> 
                            <div class="form-group col-md-4">
                               <label class="control-label">Nombre (tienda) <font color="red">*</font></label>
                               <input type="text" class="form-control valid validText" id="NombreTienda" name="NombreTienda" value="<?= $empresa['empresa'][0]->nombre_tienda;?>" placeholder="TiendaVirtual" maxlength="30">
                            </div> 
                        </div>     
                        <div class="form-row">               
                            <div class="form-group col-md-4">
                               <label for="txt">Costo (envío) EN USD para evitar errores<font color="red">*</font></label>
                               <input type="text" class="form-control valid validNumber" id="CostoEnvio" name="CostoEnvio" placeholder="10" value="<?= $empresa['empresa'][0]->costo_evio;?>"required="">
                            </div>   
                            <div class="form-group col-md-4">
                               <label for="txt">Costo (envío) peso colombianio<font color="red">*</font></label>
                               <input type="text" class="form-control valid validNumber" id="costo_envioP" name="costo_envioP" placeholder="20000" value="<?= $empresa['empresa'][0]->costo_envioP;?>"required="">
                            </div>                          
                          <div class="form-group col-md-4">
                            <label for="txt">Facebook(<font color="red">*</font>)</label>
                                <input type="text" class="form-control " id="Facebook" name="Facebook" placeholder="link perfil"value="<?= $empresa['empresa'][0]->facebook;?>" required="">
                            </div>                            
                        </div>      
                        <div class="form-row">  
                            <div class="form-group col-md-4">
                               <label  for="txt">Instagram</label>
                               <input type="text" class="form-control " id="Instagram" name="Instagram" value="<?= $empresa['empresa'][0]->instagram;?>"placeholder="link perfil">
                            </div>                     
                            <div class="form-group col-md-4">
                               <label for="txt">Linkedin</label>
                               <input type="text" class="form-control " id="Linkedin" name="Linkedin" value="<?= $empresa['empresa'][0]->linkedin;?>" placeholder="link perfil">
                            </div>                                                            
                            <div class="form-group col-md-4">
                               <label for="txt">Twitter</label>
                               <input type="text" class="form-control " id="Twitter" name="Twitter" value="<?= $empresa['empresa'][0]->twitter;?>"placeholder="link perfil">
                            </div>  
                       </div>   
                       <div class="form-row">
                       <div class="form-group col-md-4"> 
                            <input type="hidden" class="form-control" id="Logo" name="Logo" type="text"  value="" >                                                      
                            <div class="photo">
                                <label for="foto2">Logo (133 x 17)</label>
                                <div class="prevPhoto2">
                                <span class="delPhoto notBlock">X</span>
                                <label for="foto2"></label>
                                <div>
                                    <img id="img" src="<?=$url['url_logo']?>">
                                </div>
                                </div>
                                <div class="upimg">
                                <input type="file" name="foto2" id="foto2">
                                </div>
                                <div id="form_alert"></div>
                            </div>
                       </div>                    
                          </div>
                          <hr>
                          <p class="text-primary">Datos Paypal.</span></p>
                          <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Url paypal<font color="red">*</font></label>
                                <input class="form-control" type="text" id="url" name="url"  placeholder="https://api-m.paypal.com" value="<?= $empresa['empresa'][0]->urlpaypal;?>"required="" disabled="">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Idcliente paypal <font color="red">*</font></label>
                                <input class="form-control" type="text" id="idClientePaypal" name="idClientePaypal" placeholder="AbhJ6bOAngL_xCl7s_lq1Z5YqA1N" value="<?= $empresa['empresa'][0]->idcliente_paypal;?>"required="">
                            </div>

                            <div class="form-group col-md-12">
                                <label>Secret paypal <font color="red">*</font></p></label>
                                <input class="form-control" type="text" id="SecretPaypal" name="SecretPaypal" placeholder="ENuoJMfzelQGIBCniQII2gtpd2Yn4Ted"value="<?= $empresa['empresa'][0]->secret_paypal;?>" required="">
                            </div>
                          </div>
                          <div class="form-row">                                                   
                         <div class="title-footer">
                              <button id="btnActionForm" class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">
                                Guardar</span> </button>&nbsp;&nbsp;&nbsp;

                             <button onclick="btnActionCancela();" class="btn btn-danger" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i><span id="btnText">
                                Cerrar</span> </button>&nbsp;&nbsp;&nbsp;
                          </div>
                       </form>
                        </div>
                   </div>
               </div> 
             </div>
     </div>  


 </main>
   
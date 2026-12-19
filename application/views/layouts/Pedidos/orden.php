<style>  
    #img{
           max-width: 150px;
           max-height: 65px;
           width: auto;
           height: auto;
           object-fit: contain;
       }
    .timeline-envio {
           border-left: 3px solid #d9741d;
           margin-left: 10px;
           padding-left: 20px;
       }
    .timeline-envio-item {
           position: relative;
           background: #fff;
           border: 1px solid #e5e7eb;
           border-radius: 8px;
           padding: 14px 16px;
           margin-bottom: 14px;
       }
    .timeline-envio-dot {
           position: absolute;
           left: -29px;
           top: 16px;
           width: 15px;
           height: 15px;
           border-radius: 50%;
           background: #d9741d;
           border: 3px solid #fff;
           box-shadow: 0 0 0 2px #d9741d;
       }
</style>
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-file-text-o"></i> Pedidos <small>Tienda Virtual</small> </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>pedidos"> Pedidos</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <?php
          $clientes = (!empty($pedidos) && !empty($pedidos['cliente'])) ? $pedidos['cliente'] : array();
          $ordenes  = (!empty($pedidos) && !empty($pedidos['orden']))   ? $pedidos['orden']   : array();
          $detalles = (!empty($pedidos) && !empty($pedidos['detalle'])) ? $pedidos['detalle'] : array();
          $orden    = !empty($ordenes)  ? $ordenes[0]  : null;
          $cliente  = !empty($clientes) ? $clientes[0] : null;
          if(empty($orden)){
        ?>
        <p>Datos no encontrados</p>
        <?php }else{
            $totalF = 0;
        ?>
        <section id="sPedido" class="invoice">
          <div class="row mb-4">
            <div id="header" class="col-6" >            
            <img id="img" src="<?=$url_logo?>" >
              <?php if( $orden->tipopagoid == 1){ 
                  $totalF =  CURRENCY.' '. formatMoney($orden->USD); 
                ?>
                 <h2 class="page-header"><img src="<?= base_url(); ?>assets/Template/Admin/images/img-paypal.jpg" ></h2>
              <?php }else{  $totalF = SMONEY.' '. formatMoney($orden->monto); }; ?>
            </div>
            <div class="col-6">
              <h5 class="text-right">Fecha: <?= $orden->fecha ?></h5>
            </div>
          </div>
          <div class="row invoice-info">
            <div class="col-4">
            <?php  
              $this->load->model("ConfiguracionModel");
              $empresa = $this->ConfiguracionModel->getEmpresa();
              $telefono =  $empresa[0]->telefono;
              $N_empresa =  $empresa[0]->empresa; 
              $direccion =  $empresa[0]->direccion; 
              $email_empresa =  $empresa[0]->email_empresa; 
              $web_empresa =  $empresa[0]->web_empresa; 
            
            ?>
              <address><strong><?=    $N_empresa; ?></strong><br>
                <?=  $direccion ?><br>
                <?=  $telefono  ?><br>
                <?=  $email_empresa ?><br>
                <?=  $web_empresa ?>
              </address>
            </div>
            <div class="col-4">
              <address>
                <?php if (!empty($cliente)) { ?>
                  <strong><?= $cliente->nombres.' '.$cliente->apellidos ?></strong><br>
                  Envío: <?= $orden->direccion_envio; ?><br>
                  Tel: <?= $cliente->telefono ?><br>
                  Email: <?= $cliente->email_user ?>
                <?php } else { ?>
                  <strong class="text-muted">Cliente eliminado</strong><br>
                  Envío: <?= $orden->direccion_envio; ?>
                <?php } ?>
              </address>
            </div>
            <div class="col-4"><b>Orden #<?= $orden->idpedido ?></b><br> 
                <b>Pago: </b><?= $orden->tipopago ?><br>
                <?php 
                foreach($ordenes as $orde) {                                
     
                 $transaccion = $orde->idtransaccionpaypal != "" ? 
                                $orde->idtransaccionpaypal : 
                                $orde->referenciacobro;
                                        
                
                if($transaccion == null){
                  $transacciones = 0;
                }else{
                  $transacciones =  $transaccion;
                }?>
              
                <b>Transacción:</b> <?= $transacciones ?> <br>
                <b>Estado:</b> <?= $orden->status ?> <br>
                <b>Monto:</b> <?=  $totalF ; }  ?>
            </div>
          </div>
          <div class="row">
            <div class="col-12 table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Descripción</th>
                    <th class="text-right">Precio</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-right">Importe</th>
                  </tr>
                </thead>
                <tbody>
                    <?php 
                        $subtotal = 0;
                        $subtotalF = 0;
                        $precio = 0;
                        $monto = 0;
                        $costo_envio = 0;                  
                        if(!empty($detalles)){                          
                            foreach($detalles as $detall) {  

                              if( $orden->tipopagoid == 1){
                                $subtotalF =  CURRENCY.' '.formatMoney($subtotal += $detall->cantidad * $detall->USD);
                                $precio =  CURRENCY.' '. formatMoney($detall->cantidad * $detall->USD);
                                $precio2 =  CURRENCY.' '. formatMoney($detall->USD);
                                $monto = CURRENCY.' '. formatMoney($orden->USD);
                                $costo_envio = CURRENCY.' '. formatMoney($orden->costo_envio);
                              }else{
                                $subtotalF =  SMONEY.' '.formatMoney($subtotal += $detall->cantidad * $detall->precio);
                                $precio =  SMONEY.' '. formatMoney($detall->cantidad * $detall->precio);
                                $precio2 =  SMONEY.' '. formatMoney($detall->precio);
                                $monto = SMONEY.' '. formatMoney($orden->monto);
                                $costo_envio = SMONEY.' '. formatMoney($orden->costo_envioP);
                              }    
                               

                     ?>
                  <tr>
                    <td><?= $detall->producto ?></td>
                    <td class="text-right"><?=$precio2 ?></td>
                    <td class="text-center"><?= $detall->cantidad ?></td>
                    <td class="text-right"><?= $precio ?></td>
                  </tr>
                  <?php 
                            
                        }   }
                   ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Sub-Total:</th>
                        <td class="text-right"><?= $subtotalF ?></td>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Envío:</th>
                        <td class="text-right"><?= $costo_envio ?></td>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Total:</th>
                        <td class="text-right"><?= $monto ?></td>
                    </tr>
                </tfoot>
              </table>
            </div>
          </div>
          <div class="row d-print-none mt-2">
            <div class="col-12 text-right"><a class="btn btn-primary" style="background:#d9741d;border-color:#d9741d;" href="javascript:window.print('#sPedido');" ><i class="fa fa-print"></i> Imprimir</a></div>
          </div>
        </section>

        <?php
          $esAdmin = isset($_SESSION['userData']) && $_SESSION['userData']->idrol != RCLIENTES;
          $listaSeg = isset($seguimientos) ? $seguimientos : array();
          $ultimoSeg = !empty($listaSeg) ? $listaSeg[0] : null;
        ?>
        <div class="mt-4 pt-3 border-top d-print-none">
          <h4 class="mb-3" style="color:#4a2508;"><i class="fa fa-truck mr-2" style="color:#d9741d;"></i>Seguimiento de Envío y Novedades</h4>

          <?php if ($esAdmin) { ?>
          <div class="card mb-4" style="border-color:#fed7aa;background:#fffbf5;">
            <div class="card-header font-weight-bold text-white" style="background:#d9741d;">
              <i class="fa fa-plus-circle mr-1"></i> Registrar envío, guía o novedad de transportadora (notifica automáticamente al cliente por correo)
            </div>
            <div class="card-body">
              <form id="formSeguimientoEnvio">
                <input type="hidden" name="pedidoid" value="<?= $orden->idpedido; ?>">
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label for="transportadora">Transportadora</label>
                    <input type="text" id="transportadora" name="transportadora" class="form-control" list="listaTransportadoras"
                      value="<?= $ultimoSeg ? htmlspecialchars($ultimoSeg->transportadora, ENT_QUOTES, 'UTF-8') : ''; ?>"
                      placeholder="Ej: Servientrega, Coordinadora, Interrapidísimo">
                    <datalist id="listaTransportadoras">
                      <option value="Servientrega">
                      <option value="Coordinadora">
                      <option value="Interrapidísimo">
                      <option value="Envía">
                      <option value="TCC">
                      <option value="Deprisa">
                      <option value="Mensajería Local">
                    </datalist>
                  </div>
                  <div class="form-group col-md-4">
                    <label for="numero_guia">Número de Guía</label>
                    <input type="text" id="numero_guia" name="numero_guia" class="form-control"
                      value="<?= $ultimoSeg ? htmlspecialchars($ultimoSeg->numero_guia, ENT_QUOTES, 'UTF-8') : ''; ?>"
                      placeholder="Ej: 9012345678">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="estado_envio">Estado / Novedad <span class="text-danger">*</span></label>
                    <select id="estado_envio" name="estado_envio" class="form-control" required>
                      <option value="Preparando pedido">Preparando pedido</option>
                      <option value="Despachado / En tránsito">Despachado / En tránsito</option>
                      <option value="En reparto">En reparto</option>
                      <option value="Retraso en entrega">Retraso en entrega</option>
                      <option value="Dirección no encontrada">Dirección no encontrada</option>
                      <option value="Devolución a remitente">Devolución a remitente</option>
                      <option value="Entregado">Entregado</option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="url_rastreo">URL de Rastreo en Transportadora (opcional)</label>
                    <input type="url" id="url_rastreo" name="url_rastreo" class="form-control"
                      value="<?= $ultimoSeg ? htmlspecialchars($ultimoSeg->url_rastreo, ENT_QUOTES, 'UTF-8') : ''; ?>"
                      placeholder="https://www.servientrega.com/...">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="observacion">Observación / Detalle para el cliente</label>
                    <input type="text" id="observacion" name="observacion" class="form-control"
                      placeholder="Ej: La transportadora reportó que no se encontró la dirección, se reprogramó para mañana">
                  </div>
                </div>
                <button type="submit" id="btnGuardarSeg" class="btn btn-primary" style="background:#d9741d;border-color:#d9741d;">
                  <i class="fa fa-paper-plane"></i> Registrar movimiento y notificar al cliente
                </button>
              </form>
            </div>
          </div>
          <script>
          document.addEventListener('DOMContentLoaded', function() {
            var frmSeg = document.getElementById('formSeguimientoEnvio');
            if (!frmSeg) return;
            frmSeg.addEventListener('submit', function(e) {
              e.preventDefault();
              var btn = document.getElementById('btnGuardarSeg');
              if (btn) btn.disabled = true;
              fetch('<?= base_url(); ?>Pedidos/registrarSeguimiento', { method: 'POST', body: new FormData(frmSeg) })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                  Swal.fire({ icon: res.status ? 'success' : 'error', title: res.status ? 'Registrado' : 'Error', text: res.msg });
                  if (res.status) setTimeout(function() { window.location.reload(); }, 1000);
                })
                .catch(function() {
                  Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo registrar el movimiento.' });
                })
                .finally(function() { if (btn) btn.disabled = false; });
            });
          });
          </script>
          <?php } ?>

          <?php if (empty($listaSeg)) { ?>
            <div class="alert alert-light border text-muted">
              <i class="fa fa-info-circle mr-1"></i> Aún no se han registrado movimientos de transportadora para este pedido.
            </div>
          <?php } else { ?>
            <div class="timeline-envio">
              <?php foreach ($listaSeg as $seg) {
                $estL = strtolower($seg->estado_envio);
                $badgeCls = 'badge-warning';
                if (strpos($estL, 'entregado') !== false) $badgeCls = 'badge-success';
                elseif (strpos($estL, 'retraso') !== false || strpos($estL, 'devoluci') !== false || strpos($estL, 'no encontrada') !== false) $badgeCls = 'badge-danger';
              ?>
              <div class="timeline-envio-item">
                <span class="timeline-envio-dot"></span>
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                  <span class="badge <?= $badgeCls; ?> px-2 py-1" style="font-size:12px;"><?= htmlspecialchars($seg->estado_envio, ENT_QUOTES, 'UTF-8'); ?></span>
                  <small class="text-muted"><i class="fa fa-clock-o mr-1"></i><?= date('d/m/Y H:i', strtotime($seg->fecha)); ?></small>
                </div>
                <div class="small mt-1">
                  <?php if (!empty($seg->transportadora)) { ?>
                    <span class="mr-3"><strong>Transportadora:</strong> <?= htmlspecialchars($seg->transportadora, ENT_QUOTES, 'UTF-8'); ?></span>
                  <?php } ?>
                  <?php if (!empty($seg->numero_guia)) { ?>
                    <span class="mr-3"><strong>Guía:</strong> <code><?= htmlspecialchars($seg->numero_guia, ENT_QUOTES, 'UTF-8'); ?></code></span>
                  <?php } ?>
                  <?php if (!empty($seg->url_rastreo)) { ?>
                    <a href="<?= htmlspecialchars($seg->url_rastreo, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:12px;">
                      <i class="fa fa-external-link"></i> Rastrear
                    </a>
                  <?php } ?>
                </div>
                <?php if (!empty($seg->observacion)) { ?>
                  <p class="mb-0 mt-2 text-dark" style="font-size:13.5px;"><?= nl2br(htmlspecialchars($seg->observacion, ENT_QUOTES, 'UTF-8')); ?></p>
                <?php } ?>
              </div>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
        <?php
              } ?>
      </div>
    </div>
  </div>
</main>
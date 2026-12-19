
<div class="modal fade" id="modalFormPedido" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" >
    <div class="modal-content">
      <div class="modal-header headerUpdate">
        <h5 class="modal-title" id="titleModal">Actualizar Pedido</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <?php 
            $clientes = !empty($pedido['cliente']) ? $pedido['cliente'] : array();
            $ordenes  = !empty($pedido['orden'])   ? $pedido['orden']   : array();
            $orden    = !empty($ordenes)  ? $ordenes[0]  : null;
            $cliente  = !empty($clientes) ? $clientes[0] : null;
        ?>
      </div>
      <?php if (!empty($orden)) { ?>
      <div class="modal-body">
            <form id="formUpdatePedido" name="formUpdatePedido" class="form-horizontal">
              <input type="hidden" id="idpedido" name="idpedido" value="<?= $orden->idpedido ?>" required="">
              <table class="table table-bordered">
                  <tbody>
                      <tr>
                          <td width="210">No. Pedido</td>
                          <td><?= $orden->idpedido ?></td>
                      </tr>
                      <tr>
                          <td>Cliente:</td>
                          <td><?= !empty($cliente) ? $cliente->nombres.' '.$cliente->apellidos : '<span class="text-muted font-italic">Cliente eliminado</span>' ?></td>
                      </tr>
                      <tr>
                          <td>Importe total:</td>
                          <td><?= SMONEY.' '.$orden->monto ?></td>
                      </tr>
                      <tr>
                          <td>Transacción:</td>
                          <td>
                            <?php 
                                if($orden->tipopagoid == 1){
                                    echo $orden->idtransaccionpaypal;
                                }else{
                            ?>
                            <input type="text" name="txtTransaccion" id="txtTransaccion" class="form-control" value="<?= $orden->referenciacobro ?>" required="">
                                <?php } ?>
                          </td>
                      </tr>
                      <tr>
                          <td>Tipo pago:</td>
                          <td>
                            <?php 
                                if($orden->tipopagoid == 1){
                                    echo $orden->tipopago;
                                }else{
                            ?>
                              <select name="listTipopago" id="listTipopago" class="form-control selectpicker" data-live-search="true" required="">
                                  <?php 
                                    for ($i=0; $i < count($tipospago) ; $i++) {
                                        $selected = "";
                                        if( $tipospago[$i]->idtipopago == $orden->tipopagoid){
                                            $selected = " selected ";
                                        }
                                   ?>
                                    <option value="<?= $tipospago[$i]->idtipopago ?>" <?= $selected ?> ><?= $tipospago[$i]->tipopago ?></option>
                                <?php } ?>
                              </select>
                          <?php } ?>
                          </td>
                      </tr>
                      <tr>
                          <td>Estado:</td>
                          <td>
                              <select name="listEstado" id="listEstado" class="form-control selectpicker" data-live-search="true" required="">
                                  <?php 
                                    for ($i=0; $i < count(STATUS) ; $i++) {
                                        $selected = "";
                                        if( STATUS[$i] == $orden->status){
                                            $selected = " selected ";
                                        }
                                   ?>
                                   <option value="<?= STATUS[$i] ?>" <?= $selected ?> ><?= STATUS[$i] ?></option>
                               <?php } ?>
                              </select>
                          </td>
                      </tr>
                  </tbody>
              </table>
              <div class="tile-footer">
                <button id="btnActionForm" class="btn btn-info" type="submit" ><i class="fa fa-fw fa-lg fa-check-circle"></i><span>Actualizar</span></button>&nbsp;&nbsp;&nbsp;
                <button class="btn btn-danger" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar</button>
            </div>
              
            </form>
      </div>
      <?php } else { ?>
      <div class="modal-body">
        <p class="text-muted mb-0">No se encontró la información del pedido.</p>
      </div>
      <?php } ?>
    </div>
  </div>
</div>
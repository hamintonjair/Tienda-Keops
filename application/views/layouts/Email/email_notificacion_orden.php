<?php
$this->load->model("ConfiguracionModel");
$empresa = $this->ConfiguracionModel->getEmpresa();
$telefono = !empty($empresa) ? $empresa[0]->telefono : '';
$N_empresa = !empty($empresa) ? $empresa[0]->empresa : 'Tienda Virtual';
$direccion = !empty($empresa) ? $empresa[0]->direccion : '';
$email_empresa = !empty($empresa) ? $empresa[0]->email_empresa : '';
$logoUrl = base_url() . 'Tienda/logoEmpresa';

$ordenObj = !empty($orden) ? $orden[0] : null;
$nombreCliente = isset($_SESSION['userData']) ? ($_SESSION['userData']->nombres . ' ' . $_SESSION['userData']->apellidos) : '';
$telCliente = isset($_SESSION['userData']) ? $_SESSION['userData']->telefono : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Orden #<?= $ordenObj ? $ordenObj->idpedido : ''; ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
          <tr>
            <td style="background:#d9741d;padding:22px 26px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="width:140px;vertical-align:middle;">
                    <img src="<?= $logoUrl; ?>" alt="Logo" style="max-height:50px;max-width:130px;background:#ffffff;padding:5px 8px;border-radius:8px;">
                  </td>
                  <td style="text-align:right;color:#ffffff;vertical-align:middle;">
                    <div style="font-size:19px;font-weight:bold;"><?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?></div>
                    <div style="font-size:13px;opacity:0.95;margin-top:3px;">Orden #<strong><?= $ordenObj ? $ordenObj->idpedido : ''; ?></strong></div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:26px;">
              <p style="margin:0 0 18px;font-size:14px;color:#4b5563;">
                ¡Gracias por tu compra! Hemos recibido tu pedido y ya lo estamos procesando. A continuación encontrarás el resumen:
              </p>

              <table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;margin-bottom:20px;font-size:13px;">
                <tr>
                  <td style="padding:14px 16px;vertical-align:top;width:50%;">
                    <div style="color:#9a3412;font-weight:bold;text-transform:uppercase;font-size:11px;margin-bottom:6px;">Datos del cliente</div>
                    <div><strong><?= htmlspecialchars($nombreCliente, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                    <div>Tel: <?= htmlspecialchars($telCliente, ENT_QUOTES, 'UTF-8'); ?></div>
                    <div>Envío: <?= $ordenObj ? htmlspecialchars($ordenObj->direccion_envio, ENT_QUOTES, 'UTF-8') : ''; ?></div>
                  </td>
                  <td style="padding:14px 16px;vertical-align:top;width:50%;text-align:right;">
                    <div style="color:#9a3412;font-weight:bold;text-transform:uppercase;font-size:11px;margin-bottom:6px;">Detalles del pedido</div>
                    <div>Fecha: <?= $ordenObj ? $ordenObj->fecha : ''; ?></div>
                    <?php if ($ordenObj && $ordenObj->tipopagoid == 1) { ?>
                      <div>Método: <?= htmlspecialchars($ordenObj->tipopago, ENT_QUOTES, 'UTF-8'); ?></div>
                      <div>Transacción: <?= htmlspecialchars($ordenObj->idtransaccionpaypal, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php } elseif ($ordenObj) { ?>
                      <div>Método: Pago contra entrega</div>
                      <div>Tipo: <?= htmlspecialchars($ordenObj->tipopago, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php } ?>
                  </td>
                </tr>
              </table>

              <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin-bottom:16px;">
                <thead>
                  <tr style="background:#4a2508;color:#ffffff;">
                    <th align="left" style="padding:10px;">Producto</th>
                    <th align="right" style="padding:10px;">Precio</th>
                    <th align="center" style="padding:10px;">Cant.</th>
                    <th align="right" style="padding:10px;">Importe</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $subtotal = 0;
                  $envioFmt = '';
                  $totalFmt = '';
                  $subtotalFmt = '';
                  if (!empty($detalle) && $ordenObj) {
                    foreach ($detalle as $pro) {
                      if ($ordenObj->tipopagoid == 1) {
                        $line = $pro->cantidad * $pro->USD;
                        $subtotal += $line;
                        $pFmt = CURRENCY . ' ' . formatMoney($pro->USD);
                        $iFmt = CURRENCY . ' ' . formatMoney($line);
                        $subtotalFmt = CURRENCY . ' ' . formatMoney($subtotal);
                        $envioFmt = CURRENCY . ' ' . formatMoney($ordenObj->costo_envio);
                        $totalFmt = CURRENCY . ' ' . formatMoney($ordenObj->USD);
                      } else {
                        $line = $pro->cantidad * $pro->precio;
                        $subtotal += $line;
                        $pFmt = SMONEY . ' ' . formatMoney($pro->precio);
                        $iFmt = SMONEY . ' ' . formatMoney($line);
                        $subtotalFmt = SMONEY . ' ' . formatMoney($subtotal);
                        $envioFmt = SMONEY . ' ' . formatMoney($ordenObj->costo_envioP);
                        $totalFmt = SMONEY . ' ' . formatMoney($ordenObj->monto);
                      }
                  ?>
                  <tr style="border-bottom:1px solid #e5e7eb;">
                    <td style="padding:9px 10px;"><?= htmlspecialchars($pro->producto, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td align="right" style="padding:9px 10px;"><?= $pFmt; ?></td>
                    <td align="center" style="padding:9px 10px;"><?= $pro->cantidad; ?></td>
                    <td align="right" style="padding:9px 10px;font-weight:bold;"><?= $iFmt; ?></td>
                  </tr>
                  <?php } } ?>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="3" align="right" style="padding:7px 10px;color:#4b5563;">Subtotal:</td>
                    <td align="right" style="padding:7px 10px;"><?= $subtotalFmt; ?></td>
                  </tr>
                  <tr>
                    <td colspan="3" align="right" style="padding:7px 10px;color:#4b5563;">Envío:</td>
                    <td align="right" style="padding:7px 10px;"><?= $envioFmt; ?></td>
                  </tr>
                  <tr style="background:#fff7ed;">
                    <td colspan="3" align="right" style="padding:10px;font-weight:bold;font-size:15px;color:#9a3412;">Total:</td>
                    <td align="right" style="padding:10px;font-weight:bold;font-size:15px;color:#d9741d;"><?= $totalFmt; ?></td>
                  </tr>
                </tfoot>
              </table>

              <div style="text-align:center;margin-top:20px;">
                <a href="<?= base_url(); ?>pedidos/orden/<?= $ordenObj ? $ordenObj->idpedido : ''; ?>" style="display:inline-block;background:#d9741d;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:11px 26px;border-radius:8px;">
                  Ver estado de mi pedido
                </a>
              </div>
            </td>
          </tr>
          <tr>
            <td style="background:#4a2508;padding:16px 24px;text-align:center;color:#fde68a;font-size:12px;">
              <strong><?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?></strong> &middot; <?= htmlspecialchars($direccion, ENT_QUOTES, 'UTF-8'); ?> &middot; Tel: <?= htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8'); ?> &middot; <?= htmlspecialchars($email_empresa, ENT_QUOTES, 'UTF-8'); ?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>

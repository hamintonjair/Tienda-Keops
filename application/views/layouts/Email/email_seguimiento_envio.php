<?php
$this->load->model("ConfiguracionModel");
$empresa = $this->ConfiguracionModel->getEmpresa();
$N_empresa = !empty($empresa) ? $empresa[0]->empresa : 'Tienda Virtual';
$telefono = !empty($empresa) ? $empresa[0]->telefono : '';
$email_empresa = !empty($empresa) ? $empresa[0]->email_empresa : '';
$logoUrl = base_url() . 'Tienda/logoEmpresa';

$estadoLower = strtolower($estado_envio);
$badgeBg = '#d9741d';
if (strpos($estadoLower, 'entregado') !== false) {
    $badgeBg = '#16a34a';
} elseif (strpos($estadoLower, 'retraso') !== false || strpos($estadoLower, 'devoluci') !== false || strpos($estadoLower, 'no encontrada') !== false) {
    $badgeBg = '#dc2626';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Envío - Orden #<?= $pedidoid; ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
          <tr>
            <td style="background:#d9741d;padding:22px 26px;text-align:center;">
              <img src="<?= $logoUrl; ?>" alt="<?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?>" style="max-height:50px;max-width:160px;background:#ffffff;padding:5px 10px;border-radius:8px;margin-bottom:8px;">
              <h1 style="margin:0;color:#ffffff;font-size:20px;">Actualización de tu Pedido #<?= $pedidoid; ?></h1>
            </td>
          </tr>
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 14px;font-size:15px;color:#374151;">Hola <strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?></strong>,</p>
              <p style="margin:0 0 18px;font-size:14px;color:#4b5563;line-height:1.6;">
                Te informamos un nuevo movimiento registrado en el envío de tu pedido:
              </p>

              <table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;margin-bottom:20px;">
                <tr>
                  <td style="padding:18px 20px;">
                    <div style="margin-bottom:12px;">
                      <span style="display:inline-block;background:<?= $badgeBg; ?>;color:#ffffff;font-weight:bold;font-size:13px;padding:6px 14px;border-radius:20px;">
                        <?= htmlspecialchars($estado_envio, ENT_QUOTES, 'UTF-8'); ?>
                      </span>
                    </div>
                    <?php if (!empty($transportadora)) { ?>
                      <p style="margin:0 0 6px;font-size:14px;"><strong>Transportadora:</strong> <?= htmlspecialchars($transportadora, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php } ?>
                    <?php if (!empty($numero_guia)) { ?>
                      <p style="margin:0 0 6px;font-size:14px;"><strong>Número de Guía:</strong> <span style="font-family:monospace;font-weight:bold;color:#9a3412;"><?= htmlspecialchars($numero_guia, ENT_QUOTES, 'UTF-8'); ?></span></p>
                    <?php } ?>
                    <?php if (!empty($observacion)) { ?>
                      <p style="margin:10px 0 0;font-size:14px;color:#374151;background:#ffffff;padding:10px 12px;border-radius:6px;border-left:3px solid <?= $badgeBg; ?>;">
                        <strong>Detalle / Novedad:</strong><br><?= nl2br(htmlspecialchars($observacion, ENT_QUOTES, 'UTF-8')); ?>
                      </p>
                    <?php } ?>
                  </td>
                </tr>
              </table>

              <div style="text-align:center;">
                <?php if (!empty($url_rastreo)) { ?>
                  <a href="<?= htmlspecialchars($url_rastreo, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" style="display:inline-block;background:#d9741d;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 24px;border-radius:8px;margin:4px;">
                    Rastrear en transportadora
                  </a>
                <?php } ?>
                <a href="<?= base_url(); ?>pedidos/orden/<?= $pedidoid; ?>" target="_blank" style="display:inline-block;background:#4a2508;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 24px;border-radius:8px;margin:4px;">
                  Ver seguimiento en mi cuenta
                </a>
              </div>
            </td>
          </tr>
          <tr>
            <td style="background:#4a2508;padding:15px 24px;text-align:center;color:#fde68a;font-size:12px;">
              <?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?> &middot; Tel: <?= htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8'); ?> &middot; <?= htmlspecialchars($email_empresa, ENT_QUOTES, 'UTF-8'); ?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>

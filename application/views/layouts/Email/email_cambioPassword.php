<?php
$this->load->model("ConfiguracionModel");
$empresaRow = $this->ConfiguracionModel->getEmpresa();
$N_empresa = !empty($empresaRow) ? $empresaRow[0]->empresa : 'Tienda Virtual';
$web_empresa = !empty($empresaRow) && !empty($empresaRow[0]->web_empresa) ? $empresaRow[0]->web_empresa : base_url();
$logoUrl = base_url() . 'Tienda/logoEmpresa';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar cuenta - <?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
          <tr>
            <td style="background:#d9741d;padding:24px 28px;text-align:center;">
              <img src="<?= $logoUrl; ?>" alt="<?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?>" style="max-height:52px;max-width:170px;background:#ffffff;padding:6px 10px;border-radius:8px;margin-bottom:10px;">
              <h1 style="margin:0;color:#ffffff;font-size:21px;text-transform:uppercase;"><?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?></h1>
            </td>
          </tr>
          <tr>
            <td style="padding:32px 28px;text-align:center;">
              <h2 style="margin:0 0 12px;color:#4a2508;font-size:20px;">Hola, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?></h2>
              <p style="margin:0 0 14px;color:#4b5563;font-size:15px;line-height:1.6;">
                Recibimos una solicitud para restablecer la contraseña de tu cuenta <strong><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></strong>.
              </p>
              <p style="margin:0 0 22px;color:#4b5563;font-size:14px;line-height:1.6;">
                Haz clic en el siguiente botón para crear una nueva contraseña:
              </p>
              <a href="<?= htmlspecialchars($url_recovery, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" style="display:inline-block;background:#d9741d;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:13px 30px;border-radius:8px;">
                RESTABLECER CONTRASEÑA
              </a>
              <p style="margin:22px 0 0;color:#6b7280;font-size:12px;line-height:1.5;">
                Si el botón no funciona, copia y pega este enlace en tu navegador:<br>
                <a href="<?= htmlspecialchars($url_recovery, ENT_QUOTES, 'UTF-8'); ?>" style="color:#d9741d;word-break:break-all;"><?= htmlspecialchars($url_recovery, ENT_QUOTES, 'UTF-8'); ?></a>
              </p>
            </td>
          </tr>
          <tr>
            <td style="background:#4a2508;padding:15px 24px;text-align:center;color:#fde68a;font-size:12px;">
              <?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?> &middot; <a href="<?= base_url(); ?>" style="color:#ffffff;text-decoration:underline;"><?= htmlspecialchars($web_empresa, ENT_QUOTES, 'UTF-8'); ?></a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>

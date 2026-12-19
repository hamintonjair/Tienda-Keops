<?php
$this->load->model("ConfiguracionModel");
$empresa = $this->ConfiguracionModel->getEmpresa();
$N_empresa = !empty($empresa) ? $empresa[0]->empresa : 'Tienda Virtual';
$web_empresa = !empty($empresa) && !empty($empresa[0]->web_empresa) ? $empresa[0]->web_empresa : base_url();
$logoUrl = base_url() . 'Tienda/logoEmpresa';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenido a <?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
          <tr>
            <td style="background:#d9741d;padding:24px 28px;text-align:center;">
              <img src="<?= $logoUrl; ?>" alt="<?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?>" style="max-height:54px;max-width:180px;background:#ffffff;padding:6px 10px;border-radius:8px;margin-bottom:10px;">
              <h1 style="margin:0;color:#ffffff;font-size:22px;letter-spacing:0.5px;text-transform:uppercase;"><?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?></h1>
            </td>
          </tr>
          <tr>
            <td style="padding:32px 28px;text-align:center;">
              <h2 style="margin:0 0 12px;color:#4a2508;font-size:20px;">¡Hola, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?>!</h2>
              <p style="margin:0 0 16px;color:#4b5563;font-size:15px;line-height:1.6;">
                Bienvenido a nuestra tienda en línea. Ahora puedes realizar tus compras fácilmente y hacer seguimiento a tus pedidos desde tu cuenta.
              </p>
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;margin:20px 0;">
                <tr>
                  <td style="padding:18px 20px;text-align:left;">
                    <p style="margin:0 0 8px;font-size:13px;color:#9a3412;font-weight:bold;text-transform:uppercase;">Tus credenciales de acceso</p>
                    <p style="margin:0 0 6px;font-size:14px;color:#1f2937;"><strong>Usuario:</strong> <?= htmlspecialchars($emailC, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p style="margin:0 0 12px;font-size:14px;color:#1f2937;"><strong>Contraseña temporal:</strong> <span style="background:#ffffff;padding:3px 8px;border-radius:6px;border:1px solid #fdba74;font-family:monospace;font-weight:bold;color:#b85d12;"><?= htmlspecialchars($password, ENT_QUOTES, 'UTF-8'); ?></span></p>
                    <p style="margin:0;padding:10px 12px;background:#fef3c7;border-left:4px solid #d9741d;border-radius:4px;font-size:13px;color:#78350f;line-height:1.5;">
                      <strong>Importante:</strong> Por tu seguridad, te recomendamos <strong>cambiar esta contraseña</strong> al iniciar sesión desde tu panel en <em>Perfil &rarr; Cambiar contraseña</em>.
                    </p>
                  </td>
                </tr>
              </table>
              <a href="<?= base_url(); ?>" target="_blank" style="display:inline-block;background:#d9741d;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:13px 32px;border-radius:8px;margin-top:8px;">
                COMPRAR AHORA
              </a>
            </td>
          </tr>
          <tr>
            <td style="background:#4a2508;padding:16px 24px;text-align:center;color:#fde68a;font-size:12px;">
              <?= htmlspecialchars($N_empresa, ENT_QUOTES, 'UTF-8'); ?> &middot; <a href="<?= base_url(); ?>" style="color:#ffffff;text-decoration:underline;"><?= htmlspecialchars($web_empresa, ENT_QUOTES, 'UTF-8'); ?></a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>

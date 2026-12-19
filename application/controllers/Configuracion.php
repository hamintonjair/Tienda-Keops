<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Configuracion extends CI_Controller {

   function __construct(){

	  parent::__construct();
	  if (session_status() === PHP_SESSION_NONE) {
		  session_start();
	  }
	  if (empty($_SESSION['login'])) {
		  header('Location: ' . base_url() . 'login');
		  exit;
	  }
	  $this->load->model("Helpers");
	  $this->load->model("ConfiguracionModel");
	  $this->Helpers->getPermisos(MDCONFIGURACION);
   }
	public function configuracion()
	{	
		$datos = $this->ConfiguracionModel->getEmpresa(); 
		$logo = '';
		for($i=0;$i< count($datos);$i++){
           $logo = $datos[$i]->logo;
		}
	    $url['url_logo'] = (!empty($logo) && strpos($logo, 'data:image/') === 0)
			? $logo
			: base_url().'assets/Template/Admin/images/uploads/'.$logo;
		$empresa ['empresa'] = $datos;
		$mailAccounts = $this->ConfiguracionModel->getMailAccounts();
		$this->load->view('layouts/Administrador/header_admin');
		$this->load->view('layouts/Administrador/body');		
		$this->load->view('layouts/Administrador/nav_admin');
		$this->load->view('layouts/Configuracion/configuracion',compact('url','empresa','mailAccounts')  );
		$this->load->view('layouts/Administrador/footer_admin');
		
	}	
	public function putConfiguracion()
	{	 
		if ($this->input->is_ajax_request()) {			
		
			if(empty($this->input->post("Nombre")) || empty($this->input->post("Direccion"))|| empty($this->input->post("Telefono")) || empty( $this->input->post("Whatsapp"))|| empty($this->input->post("EmailEmpresa")) || empty($this->input->post("EmailPedido")) || empty($this->input->post("EmailSucripcion"))|| empty($this->input->post("EmailContacto"))|| empty($this->input->post("EmailRemitente")) || empty($this->input->post("Remitente"))|| empty($this->input->post("Descripcion"))|| empty($this->input->post("NombreTienda"))|| empty( $this->input->post("CostoEnvio")) || empty( $this->input->post("costo_envioP"))|| empty( $this->input->post("Facebook"))||empty( $this->input->post("idClientePaypal"))|| empty( $this->input->post("SecretPaypal"))){
				
			  $respuesta = array('status' => false, 'msg' => 'Hay campos son obligatorios.');      
			}else{  
				
				$idConfiguracion = $this->input->post("idConfiguracion");
				$Nombre =  $this->Helpers->strClean($this->input->post("Nombre"));
				$Direccion = $this->Helpers->strClean($this->input->post("Direccion"));		
				$Telefono = $this->Helpers->strClean($this->input->post("Telefono"));
				$Whatsapp = $this->Helpers->strClean($this->input->post("Whatsapp"));
				$EmailEmpresa = strtolower($this->Helpers->strClean($this->input->post("EmailEmpresa")));      
				$EmailPedido = strtolower($this->Helpers->strClean($this->input->post("EmailPedido")));  
				$EmailSucripcion = strtolower($this->Helpers->strClean($this->input->post("EmailSucripcion")));  
				$EmailContacto = strtolower($this->Helpers->strClean($this->input->post("EmailContacto")));  
				$EmailRemitente = strtolower($this->Helpers->strClean($this->input->post("EmailRemitente")));     
				$Remitente = $this->Helpers->strClean($this->input->post("Remitente"));
				$PaginaWeb =$this->Helpers->strClean($this->input->post("PaginaWeb"));  
				$Descripcion =$this->Helpers->strClean($this->input->post("Descripcion"));
				$cadena =$this->Helpers->strClean($this->input->post("NombreTienda"));
				$NombreTienda =str_replace(' ', '', $cadena);
				$CostoEnvio = $this->input->post("CostoEnvio");
				$costo_envioP = $this->input->post("costo_envioP");
				$Facebook =$this->Helpers->strClean($this->input->post("Facebook"));  
				$Instagram =$this->Helpers->strClean($this->input->post("Instagram"));
				$Linkedin =$this->Helpers->strClean($this->input->post("Linkedin"));
				$Twitter = $this->Helpers->strClean($this->input->post("Twitter"));				 
				$idClientePaypal =$this->Helpers->strClean($this->input->post("idClientePaypal"));
				$SecretPaypal =$this->Helpers->strClean($this->input->post("SecretPaypal"));				
								
				$Logo = $this->input->post("Logo");
				$descripcion = $this->input->post("txtDescripcion");
				$status = intval($this->input->post("listStatus"));					
		    	$ruta =$this->Helpers->clear_cadena($Logo );
				$ruta = str_replace(" " , "-",$ruta);	
				$empresaActual = $this->ConfiguracionModel->getEmpresa();
				$logoActual  = !empty($empresaActual) && !empty($empresaActual[0]->logo) ? $empresaActual[0]->logo : 'portada_categoria.png';
				$foto        = isset($_FILES['foto2']) ? $_FILES['foto2'] : array('name' => '', 'type' => '', 'tmp_name' => '');
				$nombre_foto = isset($foto['name']) ? $foto['name'] : '';
				$type        = isset($foto['type']) ? $foto['type'] : '';
				$url_temp    = isset($foto['tmp_name']) ? $foto['tmp_name'] : '';
				$imgPortada  = $logoActual;

				if ($this->input->post("foto_remove") == 1 && $nombre_foto == "") {
					$imgPortada = 'portada_categoria.png';
				}

				if ($nombre_foto != "" && !empty($url_temp) && file_exists($url_temp)) {
					$mime = !empty($type) ? $type : 'image/png';
					$bin = file_get_contents($url_temp);
					if ($bin !== false) {
						$imgPortada = 'data:' . $mime . ';base64,' . base64_encode($bin);
					}
				}

			}
				
			$respuesta = $this->ConfiguracionModel->updateConfiguracion( 
															$idConfiguracion,
															$Nombre, 
															$Direccion, 
															$Telefono, 
															$Whatsapp, 
															$EmailEmpresa, 
															$EmailPedido,
															$EmailSucripcion,
															$EmailContacto, 
															$EmailRemitente, 
															$Remitente, 
															$PaginaWeb, 
															$Descripcion, 
															$NombreTienda,
															$CostoEnvio, 
															$costo_envioP,
															$Facebook, 
															$Instagram, 
															$Linkedin, 
															$Twitter,														
															$idClientePaypal, 
															$SecretPaypal,
															$imgPortada );
		 
               
			if($respuesta)
			{
				$resultados = $this->Helpers->sessionUser($_SESSION['idUser']);
				$_SESSION['userData'] = $resultados;
				
				$resultado = (array('status' => true, 'post' => 'Datos Actualizados con exito'));  
			
							if($nombre_foto != "" && strpos($imgPortada, 'data:image/') !== 0 ){
								$this->Helpers->uploadImage($foto,$imgPortada);
							}

			}else
			{
				 $resultado = (array('status' => false, 'msg' => 'No es posible almacenar los datos.'));   
			}                
	  
			 echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
	
		}else{

			redirect('error');	
		}
		die();		
	}

	public function putMailConfig()
	{
		ob_start();
		$nombre      = trim((string) $this->input->post("nombre_cuenta"));
		$mail_driver = strtolower(trim((string) $this->input->post("mail_driver")));
		if (!in_array($mail_driver, array('smtp', 'brevo', 'resend'))) {
			$mail_driver = 'smtp';
		}
		$smtp_host      = trim((string) $this->input->post("smtp_host"));
		$smtp_port      = trim((string) $this->input->post("smtp_port"));
		$smtp_crypto    = strtolower(trim((string) $this->input->post("smtp_crypto")));
		$smtp_user      = trim((string) $this->input->post("smtp_user"));
		$smtp_pass      = trim((string) $this->input->post("smtp_pass"));
		$predeterminado = $this->input->post("predeterminado") ? 1 : 0;

		if (empty($nombre)) {
			$nombre = 'Cuenta ' . strtoupper($mail_driver);
		}
		if (empty($smtp_user) || empty($smtp_pass)) {
			$resultado = array('status' => false, 'msg' => 'El correo remitente/usuario y la contraseña o API Key son obligatorios.');
		} else {
			$ok = $this->ConfiguracionModel->insertMailAccount(
				$nombre,
				$mail_driver,
				$smtp_host,
				$smtp_port,
				$smtp_crypto,
				$smtp_user,
				$smtp_pass,
				$predeterminado
			);
			$resultado = $ok
				? array('status' => true, 'msg' => 'Cuenta de correo guardada correctamente.')
				: array('status' => false, 'msg' => 'No se pudo guardar la cuenta de correo.');
		}

		while (ob_get_level() > 0) { ob_end_clean(); }
		if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
		echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function setDefaultMail()
	{
		ob_start();
		$id = intval($this->input->post("id"));
		$ok = ($id > 0) ? $this->ConfiguracionModel->setDefaultMailAccount($id) : false;
		$resultado = $ok
			? array('status' => true, 'msg' => 'Cuenta establecida como predeterminada.')
			: array('status' => false, 'msg' => 'No se pudo actualizar la cuenta predeterminada.');
		while (ob_get_level() > 0) { ob_end_clean(); }
		if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
		echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function deleteMailAccount()
	{
		ob_start();
		$id = intval($this->input->post("id"));
		$ok = ($id > 0) ? $this->ConfiguracionModel->deleteMailAccount($id) : false;
		$resultado = $ok
			? array('status' => true, 'msg' => 'Cuenta de correo eliminada.')
			: array('status' => false, 'msg' => 'No se pudo eliminar la cuenta de correo.');
		while (ob_get_level() > 0) { ob_end_clean(); }
		if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
		echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function testMailConfig()
	{
		ob_start();
		$emailPrueba = trim((string) $this->input->post("email_prueba"));
		if (empty($emailPrueba) || !filter_var($emailPrueba, FILTER_VALIDATE_EMAIL)) {
			$resultado = array('status' => false, 'msg' => 'Ingrese un correo electrónico válido para la prueba.');
		} else {
			$empresa = $this->ConfiguracionModel->getEmpresa();
			$nombreEmpresa = !empty($empresa) ? $empresa[0]->empresa : 'Tienda Virtual';
			$html = '<h2>Correo de prueba - ' . htmlspecialchars($nombreEmpresa, ENT_QUOTES, 'UTF-8') . '</h2>'
				. '<p>Si recibiste este mensaje, la configuración de correo de tu tienda virtual está funcionando correctamente.</p>';
			$res = $this->Helpers->dispatchRawEmail($emailPrueba, 'Administrador', 'Correo de prueba - ' . $nombreEmpresa, $html);
			$resultado = $res['ok']
				? array('status' => true, 'msg' => 'Correo de prueba enviado correctamente a ' . $emailPrueba)
				: array('status' => false, 'msg' => $res['error']);
		}
		while (ob_get_level() > 0) { ob_end_clean(); }
		if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
		echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
		die();
	}
}

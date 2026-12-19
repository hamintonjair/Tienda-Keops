<?php
//extends para heredar
   defined('BASEPATH') OR exit('No direct script access allowed');

   class ConfiguracionModel extends  CI_Model
   {
       
    public function __construct()
    {
            parent::__construct();
    }    
    //datos empresa
	public function getEmpresa()
	{
        $this->db->select('*');
        $this->db->from('empresa');
        $request = $this->db->get()->result();    
		return $request;
	}
   	//update datos del configuracion
	public function updateConfiguracion($idConfiguracion, $Nombre, $Direccion, $Teléfono,  $Whatsapp, $EmailEmpresa,  $EmailPedido,       $EmailSucripcion, $EmailContacto, $EmailRemitente, $Remitente, $PaginaWeb, $Descripcion, $NombreTienda, $CostoEnvio,$costo_envioP,       $Facebook, $Instagram, $Linkedin,  $Twitter,  $idClientePaypal, $SecretPaypal,$imgPortada )
	{
		
			$this->db->where('id', $idConfiguracion);
			$this->db->SET('empresa',"");
			$this->db->SET('direccion',"");
			$this->db->SET('telefono',"");
			$this->db->SET('whatsapp',"");
			$this->db->SET('email_empresa',"");
            $this->db->SET('email_pedido',"");
			$this->db->SET('email_suscripcion',"");
			$this->db->SET('email_contacto',"");
			$this->db->SET('email_remitente',"");
			$this->db->SET('web_empresa',"");
            $this->db->SET('remitente',"");
			$this->db->SET('descripcion',"");
            $this->db->SET('nombre_tienda',"");
			$this->db->SET('costo_evio',"");
			$this->db->SET('costo_envioP',"");
			$this->db->SET('idcliente_paypal',"");
			$this->db->SET('secret_paypal',"");
			$this->db->SET('facebook',"");
            $this->db->SET('instagram',"");
			$this->db->SET('linkedin',"");
			$this->db->SET('twitter',"");
			if($imgPortada == "portada_categoria.png" ){
			
				$datos = array(			
					"empresa"         => $Nombre,
					"direccion"       => $Direccion,
					"telefono"        => $Teléfono,
					"whatsapp"        => $Whatsapp,			
					"email_empresa"   => $EmailEmpresa,       
					"email_pedido"    => $EmailPedido,
					"email_suscripcion"  => $EmailSucripcion,
					"email_contacto"  => $EmailContacto,
					"email_remitente" => $EmailRemitente,			
					"web_empresa"     => $PaginaWeb,      
					"remitente"       => $Remitente,			
					"descripcion"     => $Descripcion,       
					"nombre_tienda"   => $NombreTienda,
					"costo_evio"      => $CostoEnvio,
					"costo_envioP"      => $costo_envioP,
					"idcliente_paypal"  => $idClientePaypal,
					"secret_paypal"   => $SecretPaypal,			
					"facebook"        => $Facebook,    
					"instagram"       => $Instagram,
					"linkedin"        => $Linkedin,			
					"twitter"         => $Twitter,    
				
				);	
			}else{

			 $this->db->SET('logo',"");
			 $datos = array(			
				"empresa"         => $Nombre,
				"direccion"       => $Direccion,
				"telefono"        => $Teléfono,
				"whatsapp"        => $Whatsapp,			
				"email_empresa"   => $EmailEmpresa,       
                "email_pedido"    => $EmailPedido,
				"email_suscripcion"  => $EmailSucripcion,
				"email_contacto"  => $EmailContacto,
				"email_remitente" => $EmailRemitente,			
				"web_empresa"     => $PaginaWeb,      
                "remitente"       => $Remitente,			
				"descripcion"     => $Descripcion,       
                "nombre_tienda"   => $NombreTienda,
				"costo_evio"      => $CostoEnvio,
				"costo_envioP"      => $costo_envioP,
				"idcliente_paypal"  => $idClientePaypal,
				"secret_paypal"   => $SecretPaypal,			
				"facebook"        => $Facebook,    
                "instagram"       => $Instagram,
				"linkedin"        => $Linkedin,			
				"twitter"         => $Twitter,    
				"logo"            => $imgPortada, 
				  
			);		
		}

	   return $this->db->update('empresa', $datos); 	
	}

	public function updateMailConfig($idConfiguracion, $mail_driver, $smtp_host, $smtp_port, $smtp_crypto, $smtp_user, $smtp_pass)
	{
		$datos = array(
			'mail_driver' => $mail_driver,
			'smtp_host'   => $smtp_host,
			'smtp_port'   => $smtp_port,
			'smtp_crypto' => $smtp_crypto,
			'smtp_user'   => $smtp_user,
		);
		if ($smtp_pass !== '') {
			$datos['smtp_pass'] = $smtp_pass;
		}
		$this->db->where('id', $idConfiguracion);
		return $this->db->update('empresa', $datos);
	}

	public function getMailAccounts()
	{
		if (!$this->db->table_exists('configuracion_correo')) {
			return array();
		}
		$this->db->select('*');
		$this->db->from('configuracion_correo');
		$this->db->order_by('predeterminado', 'DESC');
		$this->db->order_by('id', 'DESC');
		return $this->db->get()->result();
	}

	public function getDefaultMailAccount()
	{
		if (!$this->db->table_exists('configuracion_correo')) {
			return null;
		}
		$this->db->select('*');
		$this->db->from('configuracion_correo');
		$this->db->where('predeterminado', 1);
		$this->db->limit(1);
		$row = $this->db->get()->row();
		if ($row) return $row;
		$this->db->select('*');
		$this->db->from('configuracion_correo');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		return $this->db->get()->row();
	}

	public function insertMailAccount($nombre, $mail_driver, $smtp_host, $smtp_port, $smtp_crypto, $smtp_user, $smtp_pass, $predeterminado)
	{
		$existing = $this->getMailAccounts();
		if (empty($existing)) {
			$predeterminado = 1;
		}
		if ($predeterminado) {
			$this->db->update('configuracion_correo', array('predeterminado' => 0));
		}
		return $this->db->insert('configuracion_correo', array(
			'nombre'         => $nombre,
			'mail_driver'    => $mail_driver,
			'smtp_host'      => $smtp_host,
			'smtp_port'      => $smtp_port,
			'smtp_crypto'    => $smtp_crypto,
			'smtp_user'      => $smtp_user,
			'smtp_pass'      => $smtp_pass,
			'predeterminado' => $predeterminado ? 1 : 0,
		));
	}

	public function setDefaultMailAccount($id)
	{
		$this->db->update('configuracion_correo', array('predeterminado' => 0));
		$this->db->where('id', intval($id));
		return $this->db->update('configuracion_correo', array('predeterminado' => 1));
	}

	public function deleteMailAccount($id)
	{
		$this->db->where('id', intval($id));
		$ok = $this->db->delete('configuracion_correo');
		if ($ok) {
			$def = $this->getDefaultMailAccount();
			if ($def && empty($def->predeterminado)) {
				$this->setDefaultMailAccount($def->id);
			}
		}
		return $ok;
	}
}
?>
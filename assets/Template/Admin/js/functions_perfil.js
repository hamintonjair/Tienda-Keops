
function openModalPerfil(){     
  
    $('#modalFormPerfil').modal('show');
  
}
  //Insert perfil
(function($){    
  $("#formPerfil").submit(function(e){
            e.preventDefault();
          let base_url = '/';
          var stridentificacion   = $('#txtIdentificacion').val();
          var strNombre           = $('#txtNombre').val();
          var strApellido         = $('#txtApellido').val();
          var strTelefono         = $('#txtTelefono').val();           
          var strPassword         = $('#txtPassword').val();         
          var strPasswordConfirm  = $('#txtPasswordConfirm').val(); 

          if(stridentificacion == '' || strNombre == '' || strApellido == '' || strTelefono == '')
          {
            alertError("Error", "Todos los campos son obligatorios.", "error");
              return false;
          }   
         
          else
          {  
  
            if(strPassword != ''  || strPasswordConfirm != ''){
              
                  if(strPassword.length < 5 )
                    {
                      alertError("Atención", "La contraseña debe tener un mínimo de 5 caracteres.", "info");
                      return false;
                    }   
                  if(strPassword != strPasswordConfirm){
                        alertError("Atención", "Las contraseñas no son iguales.", "info");
                        return false;
                    }   
             }     
           if(strPassword == '' && strPasswordConfirm == '' || strPassword == strPasswordConfirm ){
              $.ajax({
                      type: 'POST',
                      url: base_url + 'Usuarios/PutPerfil',
                      dataType: "json",           
                      data: {                                
                            "strIdentificacion": stridentificacion,
                            "strNombre":         strNombre,
                            "strApellido":       strApellido,
                            "strTelefono":       strTelefono,                       
                            "strPassword":       strPassword,  
                            "strPasswordConfirm":strPasswordConfirm, 
                                    
                            },             
                      success:function(dato)
                      {                       
        
                          if(dato.status == false){
                            alertError("Oops...",dato.msg, "info");                     
                            return
                            
                          }else{  
                              $('#modalFormPerfil').modal('hide'); 
                              MostrarAlert("Atención",dato.post, "success");  
                          }                                   
                      },
                      error: function()
                      {             
                        alertError("Error!","Los datos no pudieron ser ingresados", "error");                     
                      
                      },                             
                  });   
               }
           }  
        });   
   })(jQuery)   

  //Update datos fiscales 
  $(document).on("click","#formFiscal", function(e){
    e.preventDefault();
      let base_url = '/';
      var strNit             = $('#txtNit').val();
      var strNombreFiscal    = $('#txtNombreFiscal').val();
      var strDireccionFiscal = $('#txtDireccionFiscal').val();           

      if(strNit == '' || strNombreFiscal == '' || strDireccionFiscal == '')
      {
        alertError("Error", "Todos los campos son obligatorios.", "error");
          return false;
      }   
     
      else
      {      
          $.ajax({
                  type: 'POST',
                  url: base_url + 'Usuarios/PutFiscal',
                  dataType: "json",           
                  data: {                                
                        "strNit":            strNit,
                        "strNombreFiscal":   strNombreFiscal,
                        "strDireccionFiscal":strDireccionFiscal,                            
                                
                        },             
                  success:function(dato)
                  {                      
                      if(dato.status == false){
                        alertError("Oops...",dato.msg, "info");                     
                        return
                        
                      }else{  
                          MostrarAlert("Atención",dato.post, "success");  
                      }                                   
                  },
                  error: function()
                  {             
                    alertError("Error!","Los datos no pudieron ser ingresados", "error");                     
                  
                  },                             
              });   
          } 
      
  });

  // Cambiar contraseña desde pestaña del perfil (Admin y Cliente)
  $(document).on("submit", "#formCambiarPassword", function(e){
    e.preventDefault();
    var strPassword = $('#txtNuevaPass').val();
    var strPasswordConfirm = $('#txtConfirmarPass').val();

    if (strPassword == '' || strPasswordConfirm == '') {
      alertError("Error", "Todos los campos son obligatorios.", "error");
      return false;
    }
    if (strPassword.length < 5) {
      alertError("Atención", "La contraseña debe tener un mínimo de 5 caracteres.", "info");
      return false;
    }
    if (strPassword !== strPasswordConfirm) {
      alertError("Atención", "Las contraseñas no son iguales.", "info");
      return false;
    }

    var btn = $('#btnGuardarPass');
    btn.prop('disabled', true);
    $.ajax({
      type: 'POST',
      url: '/Usuarios/PutPassword',
      dataType: "json",
      data: {
        "strPassword": strPassword,
        "strPasswordConfirm": strPasswordConfirm
      },
      success: function(dato) {
        if (dato.status == false) {
          alertError("Atención", dato.msg, "info");
        } else {
          $('#formCambiarPassword')[0].reset();
          Swal.fire("¡Listo!", dato.post, "success");
        }
      },
      error: function() {
        alertError("Error", "No se pudo actualizar la contraseña.", "error");
      },
      complete: function() {
        btn.prop('disabled', false);
      }
    });
  });

  // Toggle ojito mostrar/ocultar contraseña en perfil
  $(document).on("click", ".toggle-pass-btn", function(){
    var target = $(this).data("target");
    var input = $(target);
    var icon = $(this).find("i");
    if (!input.length) return;
    if (input.attr("type") === "password") {
      input.attr("type", "text");
      icon.removeClass("fa-eye").addClass("fa-eye-slash");
    } else {
      input.attr("type", "password");
      icon.removeClass("fa-eye-slash").addClass("fa-eye");
    }
  });
  
function alertError(title, text, icon)
{
      Swal.fire({
      title,
      text,
      icon,    
      })
     
}

function MostrarAlert(title, text, icon)
{      
   Swal.fire({
      title,
      text,
      icon,    
      })
   location.reload(),           
  $('#modalFormPerfil').modal('hide');  
}
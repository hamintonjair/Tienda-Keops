
 <!--javascripts for application to work-->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script> -->
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/jquery-3.3.1.min.js"></script>
    <!-- <script src="<?php echo base_url(); ?>assets/Template/Admin/js/toastr.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> -->
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/main.js"></script>
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/fontawesome.js"></script>  
    <!-- The javascript plugin to display page loading on top-->
    <script src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/pace.min.js"></script>
    <!-- Page specific javascripts-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/jsBarcode.all.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/tinymce/tinymce.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/chart.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/dataTables.bootstrap.min.js"></script>
   
           
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/bootstrap-select.min.js"></script>
    <!-- <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/plugins/select2.min.js"></script>  -->

    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>


    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_admin.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_roles.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_usuarios.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_perfil.js?v=20261219b"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_clientes.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_categorias.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_productos.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_pedidos.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/modal.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_dashboard.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_contactos.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_paginas.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_configuracion.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/functions_fotos.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/Template/Admin/js/datepicker/jquery-ui.min.js"></script>
   
    <script>
         const base_url = "<?= base_url(); ?>";
    </script>

      <script type="text/javascript">
         $('#tableUsuarios').dataTable( {
         "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',
         buttons: [
               {
                  "extend": "copyHtml5",
                  "text": "<i class='far fa-copy'></i> Copiar",
                  "titleAttr":"Copiar",
                  "className": "btn btn-secondary",
                  "exportOptions":{
                     "columns":[0,1,2,3,4,5,6]
                  } 
               },{
                  "extend": "excelHtml5",
                  "text": "<i class='fas fa-file-excel'></i> Excel",
                  "titleAttr":"Expotar a Excel",
                  "className": "btn btn-success",
                  "exportOptions":{
                     "columns":[0,1,2,3,4,5,6]
                  }
               },{
                  "extend": "pdfHtml5",
                  "text": "<i class='fas fa-file-pdf'></i> PDF",
                  "titleAttr":"Exportar a PDF",
                  "className": "btn btn-danger",
                  "exportOptions":{
                     "columns":[0,1,2,3,4,5,6]
                  } 
               },{
                  "extend": "csvHtml5",
                  "text": "<i class='faa fa-file-csv'></i> CSV",
                  "titleAttr":"Eportar",
                  "className": "btn btn-secondary",
                  "exportOptions":{
                     "columns":[0,1,2,3,4,5,6]
                  } 
               },
            
         ],
         "resonsieve":"true",
         "bDestroy": true,
         "iDisplayLength": 10,
         "order":[[0,"desc"]]
         });
      </script>

      <script type="text/javascript">
         $('#tableRoles').dataTable({
         "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>
     
      <script type="text/javascript">
         $('#tableClientes').dataTable({
          "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               } 
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               } 
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>

      <script type="text/javascript">
         $('#tableCategorias').dataTable({
            "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>

      <script type="text/javascript">
         $('#tableProductos').dataTable({
            "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',
         "columnDefs":[
               {'className': "textcenter", "targets": [5]}, //status
               {'className': "textright", "targets": [4]},  //precio
               {'className': "textcenter", "targets": [3]}, //stock
         ],
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5,6,7]
               }
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5,6,7]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5,6,7]
               }
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5,6,7]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>

       <script type="text/javascript">
         $('#tablePedidos').dataTable({
            "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',
         "columnDefs":[
               {'className': "textcenter", "targets":  [5]},  //status
               {'className': "textcenter", "targets": [4]}, //tipo de pago
               {'className': "textright", "targets":  [3]}, //precio             
               {'className': "textcenter", "targets": [2]}, //fecha
        
         ],
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               }
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               }
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3,4,5]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>
      
      <script type="text/javascript">
         $('#tableSuscriptores').dataTable({
            "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',        
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>

      <script type="text/javascript">
         $('#tableContactos').dataTable({
            "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip',        
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2,3]
               }
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2,3]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
      </script>

     <script type="text/javascript">
      
         $('#tablePaginas').dataTable({
            "language":{"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"},
         dom: 'lBfrtip', 
         "ajax":{
         "url": " "+base_url+"Paginas/getPaginas",        
         "dataSrc":""
         },
         "columns":[
            {"data":"idpost"},
            {"data":"titulo"},
            {"data":"fecha"},
            {"data":"status"},
            {"data":"options"}
         ],
         "columnDefs": [
                    { 'className': "textcenter", "targets": [ 2 ] },
                    { 'className': "textright", "targets": [ 3 ] },              
                  ],           
        buttons: [
          {
               "extend": "copyHtml5",
               "text": "<i class='far fa-copy'></i> Copiar",
               "titleAttr":"Copiar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2]
               }
            },{
               "extend": "excelHtml5",
               "text": "<i class='fas fa-file-excel'></i> Excel",
               "titleAttr":"Expotar a Excel",
               "className": "btn btn-success",
               "exportOptions":{
                  "columns":[0,1,2]
               }
            },{
               "extend": "pdfHtml5",
               "text": "<i class='fas fa-file-pdf'></i> PDF",
               "titleAttr":"Exportar a PDF",
               "className": "btn btn-danger",
               "exportOptions":{
                  "columns":[0,1,2]
               }
            },{
               "extend": "csvHtml5",
               "text": "<i class='faa fa-file-csv'></i> CSV",
               "titleAttr":"Eportar",
               "className": "btn btn-secondary",
               "exportOptions":{
                  "columns":[0,1,2]
               } 
            }
           
          ],
        "resonsieve":"true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order":[[0,"desc"]]
        });
     </script>

 <!-- Gráficas Dashboard (Admin y Cliente) -->
    <?php
      $esClienteDash = isset($_SESSION['userData']) && $_SESSION['userData']->idrol == RCLIENTES;
      $tituloMes = $esClienteDash ? 'Compras de ' : 'Ventas de ';
      $subtituloMes = $esClienteDash ? 'Total Compras ' : 'Total Ventas ';
      $serieMes = $esClienteDash ? 'Compras' : 'Ventas';
    ?>
    <script>
      if (typeof Highcharts !== 'undefined') {
        Highcharts.setOptions({
          colors: ['#d9741d', '#2563eb', '#16a34a', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6', '#ef4444'],
          chart: {
            backgroundColor: '#ffffff',
            plotBackgroundColor: '#ffffff',
            plotBorderWidth: 0,
            plotShadow: false,
            style: { fontFamily: "'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif" }
          },
          title: {
            style: { color: '#1f2937', fontSize: '16px', fontWeight: '700' }
          },
          subtitle: {
            style: { color: '#6b7280', fontSize: '13px', fontWeight: '500' }
          },
          xAxis: {
            lineColor: '#e5e7eb',
            tickColor: '#e5e7eb',
            gridLineColor: '#f3f4f6',
            labels: { style: { color: '#4b5563', fontSize: '12px' } },
            title: { style: { color: '#4b5563', fontWeight: '600' } }
          },
          yAxis: {
            gridLineColor: '#f1f5f9',
            labels: { style: { color: '#4b5563', fontSize: '12px' } },
            title: { style: { color: '#4b5563', fontWeight: '600' } }
          },
          legend: {
            itemStyle: { color: '#374151', fontWeight: '500', fontSize: '12px' },
            itemHoverStyle: { color: '#111827' }
          },
          tooltip: {
            backgroundColor: '#ffffff',
            borderColor: '#e5e7eb',
            borderRadius: 8,
            shadow: true,
            style: { color: '#1f2937', fontSize: '12.5px' }
          },
          credits: { enabled: false },
          exporting: {
            buttons: {
              contextButton: {
                symbolStroke: '#6b7280',
                theme: { fill: '#ffffff', states: { hover: { fill: '#f3f4f6' } } }
              }
            }
          },
          lang: {
            decimalPoint: ',',
            thousandsSep: '.',
            noData: 'Sin datos para mostrar'
          }
        });
      }

      <?php if (isset($pagosMes) && !empty($pagosMes)) { ?>
      if (document.getElementById('pagosMesAnio') && typeof Highcharts !== 'undefined') {
        Highcharts.chart('pagosMesAnio', {
          chart: { type: 'pie', height: 320 },
          title: { text: 'Ventas por tipo de pago — <?= $pagosMes['mes'].' '.$pagosMes['anio'] ?>' },
          tooltip: {
            pointFormat: '<b><?= SMONEY ?> {point.y:,.0f}</b> ({point.percentage:.1f}%)'
          },
          accessibility: { point: { valueSuffix: '%' } },
          plotOptions: {
            pie: {
              innerSize: '52%',
              allowPointSelect: true,
              cursor: 'pointer',
              borderWidth: 2,
              borderColor: '#ffffff',
              dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.1f}%',
                style: { color: '#374151', fontSize: '12px', textOutline: 'none' }
              },
              showInLegend: true
            }
          },
          series: [{
            name: 'Tipo de pago',
            colorByPoint: true,
            data: [
              <?php
                if (!empty($pagosMes['tipospago'])) {
                  foreach ($pagosMes['tipospago'] as $pagos) {
                    echo "{name:'".addslashes($pagos->tipopago)."', y:".floatval($pagos->total)."},";
                  }
                }
              ?>
            ]
          }]
        });
      }
      <?php } ?>

      <?php if (isset($ventasMDia) && !empty($ventasMDia)) { ?>
      if (document.getElementById('graficaMes') && typeof Highcharts !== 'undefined') {
        Highcharts.chart('graficaMes', {
          chart: { type: 'areaspline', height: 330 },
          title: { text: '<?= $tituloMes.$ventasMDia['mes'].' de '.$ventasMDia['anio'] ?>' },
          subtitle: { text: '<?= $subtituloMes.SMONEY.' '.formatMoney($ventasMDia['total']) ?>' },
          xAxis: {
            title: { text: 'Día del mes' },
            categories: [
              <?php
                if (!empty($ventasMDia['ventas'])) {
                  foreach ($ventasMDia['ventas'] as $dia) {
                    echo "'".$dia['dia']."',";
                  }
                }
              ?>
            ]
          },
          yAxis: {
            min: 0,
            title: { text: 'Monto (<?= SMONEY ?>)' },
            labels: {
              formatter: function() {
                return '<?= SMONEY ?> ' + Highcharts.numberFormat(this.value, 0, ',', '.');
              }
            }
          },
          tooltip: {
            shared: true,
            headerFormat: '<span style="font-size:12px;color:#6b7280;">Día {point.key}</span><br/>',
            pointFormat: '<span style="color:{series.color}">●</span> {series.name}: <b><?= SMONEY ?> {point.y:,.0f}</b><br/>'
          },
          plotOptions: {
            areaspline: {
              fillColor: {
                linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                stops: [
                  [0, 'rgba(217, 116, 29, 0.28)'],
                  [1, 'rgba(217, 116, 29, 0.02)']
                ]
              },
              lineWidth: 2.5,
              marker: {
                enabled: true,
                radius: 3.5,
                fillColor: '#ffffff',
                lineWidth: 2,
                lineColor: '#d9741d'
              },
              dataLabels: {
                enabled: true,
                formatter: function() {
                  return this.y > 0 ? '<?= SMONEY ?> ' + Highcharts.numberFormat(this.y, 0, ',', '.') : '';
                },
                style: { color: '#374151', fontSize: '11px', fontWeight: '600', textOutline: 'none' }
              }
            }
          },
          series: [{
            name: '<?= $serieMes ?>',
            color: '#d9741d',
            data: [
              <?php
                if (!empty($ventasMDia['ventas'])) {
                  foreach ($ventasMDia['ventas'] as $dia) {
                    $valDia = isset($dia[0]->total) ? floatval($dia[0]->total) : 0;
                    echo $valDia.",";
                  }
                }
              ?>
            ]
          }]
        });
      }
      <?php } ?>

      <?php if (isset($ventasAnio) && !empty($ventasAnio)) { ?>
      if (document.getElementById('graficaAnio') && typeof Highcharts !== 'undefined') {
        Highcharts.chart('graficaAnio', {
          chart: { type: 'column', height: 340 },
          title: { text: 'Ventas del año <?= $ventasAnio['anio'] ?>' },
          subtitle: { text: 'Estadística de ventas por mes' },
          xAxis: {
            type: 'category',
            labels: {
              rotation: -30,
              style: { fontSize: '12px', color: '#4b5563' }
            }
          },
          yAxis: {
            min: 0,
            title: { text: 'Total ventas (<?= SMONEY ?>)' },
            labels: {
              formatter: function() {
                return '<?= SMONEY ?> ' + Highcharts.numberFormat(this.value, 0, ',', '.');
              }
            }
          },
          legend: { enabled: false },
          tooltip: {
            headerFormat: '<span style="font-size:12px;color:#6b7280;">{point.key}</span><br/>',
            pointFormat: 'Ventas: <b><?= SMONEY ?> {point.y:,.0f}</b>'
          },
          plotOptions: {
            column: {
              borderRadius: 6,
              borderWidth: 0,
              color: '#d9741d'
            }
          },
          series: [{
            name: 'Ventas',
            data: [
              <?php
                if (!empty($ventasAnio['meses'])) {
                  foreach ($ventasAnio['meses'] as $mes) {
                    $valMes = ($mes['venta'] == "" || $mes['venta'] === null) ? 0 : floatval($mes['venta']);
                    echo "['".addslashes($mes['mes'])."', ".$valMes."],";
                  }
                }
              ?>
            ],
            dataLabels: {
              enabled: true,
              formatter: function() {
                return this.y > 0 ? '<?= SMONEY ?> ' + Highcharts.numberFormat(this.y, 0, ',', '.') : '';
              },
              style: { fontSize: '11px', color: '#374151', fontWeight: '600', textOutline: 'none' }
            }
          }]
        });
      }
      <?php } ?>
    </script>
    
    <script type="text/javascript">
      if(document.location.hostname == 'pratikborsadiya.in') {
         (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
         (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
         m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
         })(window,document,'script','//www.google-analytics.com/analytics.js','ga');
         ga('create', 'UA-72504830-1', 'auto');
         ga('send', 'pageview'); 
      }
      
    </script>
  </body>
</html>

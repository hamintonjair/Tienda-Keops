<?php
  $esClienteDash = isset($_SESSION['userData']) && $_SESSION['userData']->idrol == RCLIENTES;
  $tituloMes = $esClienteDash ? 'Compras de ' : 'Ventas de ';
  $subtituloMes = $esClienteDash ? 'Total Compras ' : 'Total Ventas ';
  $serieMes = $esClienteDash ? 'Compras' : 'Ventas';
?>
<?php if ($grafica == "tipoPagoMes") { ?>
<script>
  Highcharts.chart('pagosMesAnio', {
    chart: { type: 'pie', height: 320, backgroundColor: '#ffffff', plotBackgroundColor: '#ffffff' },
    title: { text: 'Ventas por tipo de pago — <?= $pagosMes['mes'].' '.$pagosMes['anio'] ?>', style: { color: '#1f2937', fontSize: '16px', fontWeight: '700' } },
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
    credits: { enabled: false },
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
</script>
<?php } ?>

<?php if ($grafica == "ventasMes") { ?>
<script>
  Highcharts.chart('graficaMes', {
    chart: { type: 'areaspline', height: 330, backgroundColor: '#ffffff', plotBackgroundColor: '#ffffff' },
    title: { text: '<?= $tituloMes.$ventasMDia['mes'].' de '.$ventasMDia['anio'] ?>', style: { color: '#1f2937', fontSize: '16px', fontWeight: '700' } },
    subtitle: { text: '<?= $subtituloMes.SMONEY.' '.formatMoney($ventasMDia['total']) ?>', style: { color: '#6b7280', fontSize: '13px' } },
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
    credits: { enabled: false },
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
</script>
<?php } ?>

<?php if ($grafica == "ventasAnio") { ?>
<script>
  Highcharts.chart('graficaAnio', {
    chart: { type: 'column', height: 340, backgroundColor: '#ffffff', plotBackgroundColor: '#ffffff' },
    title: { text: 'Ventas del año <?= $ventasAnio['anio'] ?>', style: { color: '#1f2937', fontSize: '16px', fontWeight: '700' } },
    subtitle: { text: 'Estadística de ventas por mes', style: { color: '#6b7280', fontSize: '13px' } },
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
    credits: { enabled: false },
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
</script>
<?php } ?>

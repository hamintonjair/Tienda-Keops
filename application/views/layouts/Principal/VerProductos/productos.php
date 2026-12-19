
<!-- breadcrumb -->

<?php 
	$this->load->model("ConfiguracionModel");
	$empresa = $this->ConfiguracionModel->getEmpresa();
	$nombre_tienda =  $empresa[0]->nombre_tienda;	
?>
<?php 		if(!empty($productosT)){
		for ($p = 0; $p < count($productosT); $p++) { 

			$idproducto =$productosT[$p]->idproducto;
			$ruta_categoria = $productosT[$p]->categoriaid.'/'.$productosT[$p]->ruta_categoria;
			$urlShared = base_url()."tienda/productosView/".$productosT[$p]->idproducto.'/'.$productosT[$p]->ruta;
		}};?>

<?php for($i=0; $i < count($productosT); $i++) { ; ?>

<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="<?= base_url(); ?>" class="stext-109 cl8 hov-cl1 trans-04">
				Inicio
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>
			<a href="<?php echo base_url().'tienda/categoria/'.$ruta_categoria ?>" class="stext-109 cl8 hov-cl1 trans-04">
				<?= $productosT[$i]->categoria; ?>
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<span class="stext-109 cl4">
			<?= $productosT[$i]->nombre; ?>
			</span>
		</div>
	</div>
<?php  } ; ?>	

	<!-- Product Detail -->
	<section class="sec-product-detail bg0 p-t-65 p-b-60">
	<div class="container">
			<div class="row">
				<div class="col-md-6 col-lg-7 p-b-30">
					<div class="p-l-25 p-r-30 p-lr-0-lg">
						<div class="wrap-slick3 flex-sb flex-w">
							<div class="wrap-slick3-dots"></div>
							<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

					    <div class="col-md-9 single_left">
							<?php if(!empty($productosT) ){;
							for($i=0; $i < count($productosT); $i++) {$arrImg = $productosT[$i]->images;?>		
														
							<?php if(empty($arrImg[0]->url_image)){; ?>												
								<div class="single_image">								
										<ul  id="etalage" >														
											<li>
												<a>											
													<img class="etalage_thumb_image" src="<?= base_url().'assets/Template/Admin/images/uploads/product.png'?>" />											
												</a>
											</li>
											<li>									
												<img class="etalage_source_image" src="<?= base_url().'assets/Template/Admin/images/uploads/product.png' ?>" />
											</li>									
										</ul>
						<?php }else{ ; ?>																						
					   <div class="single_image">								
						       	<ul  id="etalage" >														
									<li>
										<a>											
											<img class="etalage_thumb_image" src="<?= $arrImg[$i]->url_image; ?>" />											
										</a>
									</li>
									<?php for ($img=1; $img< count($arrImg) ; $img++) { ?>
									<li>									
										<img class="etalage_source_image" src="<?= $arrImg[$img]->url_image; ?>" />
									</li>	
								<?php 	}; ?>								
						        </ul>
								<?php } ; ?>
						<?php } }; ?>
						    </div>										     
						  </div>
						</div>
					</div>
				</div>		
             
				<div class="col-md-6 col-lg-5 p-b-30">
				<?php if(!empty($productosT)){;
								for($i=0; $i < count($productosT); $i++) {	
							
									?>									
					<div class="p-r-50 p-t-5 p-lr-0-lg">
					   <br>
						<h4 class="mtext-105 cl2 js-name-detail p-b-14">
					    	<?=  $productosT[$i]->nombre; ?>
						</h4>

						<span class="mtext-106 cl2" >
						<?= SMONEY.formatMoney($productosT[$i]->precio);  echo " -" ?>						
						<?= CURRENCY.formatMoney($productosT[$i]->USD); ?>
						</span>

						<p class="stext-102 cl3 p-t-23" >
					    	<?= $productosT[$i]->descripcion; ?>
						</p>
						<?php
						// Detectar variantes de Color y Talla desde la descripción HTML del producto
						$variantesColorTalla = array();
						$tallasSueltas = array();
						$descHtml = isset($productosT[$i]->descripcion) ? $productosT[$i]->descripcion : '';
						if (!empty($descHtml) && stripos($descHtml, '<table') !== false && class_exists('DOMDocument')) {
							$dom = new DOMDocument();
							libxml_use_internal_errors(true);
							$dom->loadHTML('<?xml encoding="utf-8" ?>' . $descHtml);
							libxml_clear_errors();
							$rows = $dom->getElementsByTagName('tr');
							$colorIdx = -1;
							$tallaIdx = -1;
							foreach ($rows as $rIdx => $tr) {
								$cells = array();
								foreach ($tr->childNodes as $node) {
									if ($node->nodeType === XML_ELEMENT_NODE && in_array(strtolower($node->nodeName), array('td', 'th'))) {
										$cells[] = trim(preg_replace('/\s+/', ' ', $node->textContent));
									}
								}
								if (empty($cells)) continue;
								if ($rIdx === 0) {
									foreach ($cells as $cIdx => $txt) {
										if (stripos($txt, 'color') !== false) $colorIdx = $cIdx;
										if (stripos($txt, 'talla') !== false) $tallaIdx = $cIdx;
									}
									continue;
								}
								if ($tallaIdx >= 0 && isset($cells[$tallaIdx])) {
									$rawTallas = array_values(array_filter(array_map('trim', explode(',', $cells[$tallaIdx]))));
									if (!empty($rawTallas)) {
										if ($colorIdx >= 0 && !empty($cells[$colorIdx])) {
											$variantesColorTalla[$cells[$colorIdx]] = $rawTallas;
										} else {
											$tallasSueltas = array_values(array_unique(array_merge($tallasSueltas, $rawTallas)));
										}
									}
								}
							}
						} elseif (!empty($descHtml) && preg_match('/tallas?\s*[:\-]\s*([a-zA-Z0-9,\s\/]+)/i', strip_tags($descHtml), $tm)) {
							$tallasSueltas = array_values(array_filter(array_map('trim', explode(',', $tm[1]))));
						}
						$tieneVariantes = !empty($variantesColorTalla) || !empty($tallasSueltas);
						if ($tieneVariantes) {
							$coloresLista = array_keys($variantesColorTalla);
							$colorInicial = !empty($coloresLista) ? $coloresLista[0] : '';
							$tallasIniciales = !empty($coloresLista) ? $variantesColorTalla[$colorInicial] : $tallasSueltas;
						?>
						<div class="p-t-15 p-b-15" id="bloqueVariantesProducto" data-variantes='<?= htmlspecialchars(json_encode($variantesColorTalla, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>'>
							<?php if (!empty($coloresLista)) { ?>
							<div class="m-b-12">
								<label class="stext-102 cl2 d-block m-b-6" style="font-weight:700;">Color:</label>
								<div class="d-flex flex-wrap" id="selectorColores" style="gap:8px;">
									<?php foreach ($coloresLista as $idxC => $colNombre) { ?>
									<button type="button" class="btn-variante-color <?= $idxC === 0 ? 'active' : '' ?>" data-color="<?= htmlspecialchars($colNombre, ENT_QUOTES, 'UTF-8'); ?>"
										style="padding:5px 14px;border-radius:20px;border:1.5px solid <?= $idxC === 0 ? '#d9741d' : '#d1d5db' ?>;background:<?= $idxC === 0 ? '#d9741d' : '#fff' ?>;color:<?= $idxC === 0 ? '#fff' : '#333' ?>;font-size:13px;font-weight:600;cursor:pointer;">
										<?= htmlspecialchars($colNombre, ENT_QUOTES, 'UTF-8'); ?>
									</button>
									<?php } ?>
								</div>
								<input type="hidden" id="selected-color" value="<?= htmlspecialchars($colorInicial, ENT_QUOTES, 'UTF-8'); ?>">
							</div>
							<?php } ?>
							<div>
								<label class="stext-102 cl2 d-block m-b-6" style="font-weight:700;">Selecciona tu Talla: <span style="color:#d9741d;">*</span></label>
								<div class="d-flex flex-wrap" id="selectorTallas" style="gap:8px;">
									<?php foreach ($tallasIniciales as $idxT => $tallaVal) { ?>
									<button type="button" class="btn-variante-talla <?= $idxT === 0 ? 'active' : '' ?>" data-talla="<?= htmlspecialchars($tallaVal, ENT_QUOTES, 'UTF-8'); ?>"
										style="min-width:42px;padding:6px 12px;border-radius:8px;border:1.5px solid <?= $idxT === 0 ? '#d9741d' : '#d1d5db' ?>;background:<?= $idxT === 0 ? '#d9741d' : '#fff' ?>;color:<?= $idxT === 0 ? '#fff' : '#333' ?>;font-size:13px;font-weight:700;cursor:pointer;">
										<?= htmlspecialchars($tallaVal, ENT_QUOTES, 'UTF-8'); ?>
									</button>
									<?php } ?>
								</div>
								<input type="hidden" id="selected-talla" value="<?= !empty($tallasIniciales) ? htmlspecialchars($tallasIniciales[0], ENT_QUOTES, 'UTF-8') : ''; ?>">
							</div>
						</div>
						<script>
						document.addEventListener('DOMContentLoaded', function() {
							var bloque = document.getElementById('bloqueVariantesProducto');
							if (!bloque) return;
							var mapa = {};
							try { mapa = JSON.parse(bloque.getAttribute('data-variantes') || '{}'); } catch (e) {}

							function bindTallaClicks() {
								var btns = document.querySelectorAll('.btn-variante-talla');
								btns.forEach(function(btn) {
									btn.addEventListener('click', function() {
										btns.forEach(function(b) {
											b.classList.remove('active');
											b.style.borderColor = '#d1d5db';
											b.style.background = '#fff';
											b.style.color = '#333';
										});
										this.classList.add('active');
										this.style.borderColor = '#d9741d';
										this.style.background = '#d9741d';
										this.style.color = '#fff';
										var inp = document.getElementById('selected-talla');
										if (inp) inp.value = this.getAttribute('data-talla') || '';
									});
								});
							}
							bindTallaClicks();

							var colorBtns = document.querySelectorAll('.btn-variante-color');
							colorBtns.forEach(function(cBtn) {
								cBtn.addEventListener('click', function() {
									colorBtns.forEach(function(b) {
										b.classList.remove('active');
										b.style.borderColor = '#d1d5db';
										b.style.background = '#fff';
										b.style.color = '#333';
									});
									this.classList.add('active');
									this.style.borderColor = '#d9741d';
									this.style.background = '#d9741d';
									this.style.color = '#fff';
									var col = this.getAttribute('data-color') || '';
									var inpCol = document.getElementById('selected-color');
									if (inpCol) inpCol.value = col;

									var tallas = mapa[col] || [];
									var cont = document.getElementById('selectorTallas');
									if (cont) {
										cont.innerHTML = '';
										tallas.forEach(function(t, idx) {
											var b = document.createElement('button');
											b.type = 'button';
											b.className = 'btn-variante-talla' + (idx === 0 ? ' active' : '');
											b.setAttribute('data-talla', t);
											b.textContent = t;
											b.style.cssText = 'min-width:42px;padding:6px 12px;border-radius:8px;border:1.5px solid ' + (idx === 0 ? '#d9741d' : '#d1d5db') + ';background:' + (idx === 0 ? '#d9741d' : '#fff') + ';color:' + (idx === 0 ? '#fff' : '#333') + ';font-size:13px;font-weight:700;cursor:pointer;';
											cont.appendChild(b);
										});
										var inpT = document.getElementById('selected-talla');
										if (inpT) inpT.value = tallas.length ? tallas[0] : '';
										bindTallaClicks();
									}
								});
							});
						});
						</script>
						<?php } ?>					
		               <?php if($productosT[$i]->nombre != "Internet" && $productosT[$i]->nombre != "internet" &&
					    $productosT[$i]->nombre != "Servicio de Internet" && $productosT[$i]->nombre != "Servicios de Internet" &&
						$productosT[$i]->nombre != "servicio de internet" && $productosT[$i]->nombre != "servicios de internet") { ; ?>
							<div class="flex-w flex-r-m p-b-10">
								<div class="size-204 flex-w flex-m respon6-next">
									<div class="wrap-num-product flex-w m-r-20 m-tb-10">
										<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
											<i class="fs-16 zmdi zmdi-minus"></i>
										</div>

										<input id="cant-product" class="mtext-104 cl3 txt-center num-product" type="number" name="num-product" value="1" min="1">

										<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
											<i class="fs-16 zmdi zmdi-plus"></i>
										</div>
									</div>

									<button id="<?= openssl_encrypt($idproducto,METHODENCRIPT,KEY); ?>" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail">
										Agregar al carrito
									</button>
								</div>
							</div>
						</div>
                      <?php }; ?>
						<!--  -->
						<div class="flex-w flex-m p-l-100 p-t-40 respon7">
							<div class="flex-m bor9 p-r-10 m-r-11">
								Compartir en:
							</div>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Facebook"
								onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=<?= $urlShared; ?> &t=<?= $productosT[$i]->nombre ?>','ventanacompartir', 'toolbar=0, status=0, width=650, height=450');"
								>
								<i class="fa fa-facebook"></i>
							</a>

							<a href="https://twitter.com/intent/tweet?text=<?= $productosT[$i]->nombre?>&url=<?= $urlShared; ?>&hashtags=<?= 	$nombre_tienda ; ?>" target="_blank" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Twitter">
								<i class="fa fa-twitter"></i>
							</a>

							<a href="https://api.whatsapp.com/send?text=<?= $productosT[$i]->nombre.' '.$urlShared ?>" target="_blank" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="WhatsApp">
							<i class="fa fa-whatsapp" aria-hidden="true"></i>
							</a>
						</div>	
						<?php }}; ?>					
					</div>
				</div>
			</div>
			
		</div>

		<div class="bg6 flex-c-m flex-w size-302 m-t-73 p-tb-15">
		<h3>Productos Relacionados</h3>
		</div>		
			
	</section>

	<!-- Related Products -->

	<section class="bg0 p-t-23 p-b-140">
		<div class="container">			
			<!-- Slide2 -->
			<div class="wrap-slick2">
				<div class="slick2 slick-initialized slick-slider">
				<?php 
			// var_dump($productosRandow);
					if(!empty($productosRandow)){
						for ($p = 0; $p < count($productosRandow); $p++) { 
							$ruta = $productosRandow[$p]->ruta;
							if(count($productosRandow[$p]->images) > 0 ){
								$portada = $productosRandow[$p]->images[0]->url_image;
								
							}else{
								$portada = base_url().'assets/Template/Admin/images/uploads/product.png';
							}
				 ?>				
					<div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item ">		
						<!-- Block2 -->
				
						<div class="block2">
							<div class="block2-pic hov-img0">
							<img src="<?= $portada ?>"  height="350" alt="<?= $productosRandow[$p]->nombre ?>">

							<a href="<?php echo base_url().'tienda/productosView/'.$productosRandow[$p]->idproducto.'/'.$ruta; ?>" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
									Ver producto
								</a>
							</div>

							<div class="block2-txt flex-w flex-t p-t-14">
								<div class="block2-txt-child1 flex-col-l ">
								<a href="<?php echo base_url().'tienda/productosView/'.$productosRandow[$p]->idproducto.'/'.$ruta; ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
										<?= $productosRandow[$p]->nombre ?>
									</a>
									<span class="stext-105 cl3">
										<?= SMONEY.formatMoney($productosRandow[$p]->precio);  echo " -" ?>			
					                	<?= CURRENCY.formatMoney($productosRandow[$p]->USD); ?>
									</span>
								</div>							
								<div class="block2-txt-child2 flex-r p-t-3">
									<a href="#"
									 id="<?= openssl_encrypt($productosRandow[$p]->idproducto,METHODENCRIPT,KEY) ?>"
									 pr="1"
									 class="btn-addwish-b2 dis-block pos-relative js-addwish-b2 js-addcart-detail
									 icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11
									 ">
										<i class="zmdi zmdi-shopping-cart"></i>
									</a>
								</div>
							</div>
						</div>
					</div>	
				
					<?php 
						}
					}	
				 ?>				
				</div>			
		</div>
	</section>


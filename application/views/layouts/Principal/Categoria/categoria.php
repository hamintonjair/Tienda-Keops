
	
<?php
	$catActivaId = (strtolower((string)$this->uri->segment(2)) === 'categoria') ? intval($this->uri->segment(3)) : 0;
	$catActivaNombre = '';
	if (!empty($categoria) && $catActivaId > 0) {
		foreach ($categoria as $cItem) {
			if (intval($cItem->idcategoria) === $catActivaId) {
				$catActivaNombre = $cItem->nombre;
				break;
			}
		}
	}
?>
<section div class="bg0 m-t-23 p-b-140">
		<div class="container">
		 
			<div class="flex-w flex-sb-m p-b-52">
				<div class="flex-w flex-l-m filter-tope-group m-tb-10">
			     <h3>Tienda virtual - <?= $catActivaNombre !== '' ? 'Categoría: <span style="color:#d9741d;">'.htmlspecialchars($catActivaNombre, ENT_QUOTES, 'UTF-8').'</span>' : 'Categorías' ?></h3>
				</div>
				<div class="flex-w flex-c-m m-tb-10" style="gap:8px;">
					<?php if ($catActivaId > 0) { ?>
					<a href="<?= base_url() ?>tienda" class="flex-c-m stext-106 bor4 pointer trans-04 m-tb-4 px-3" style="height:40px;background:#fff7ed;color:#b85d12;border-color:#d9741d;font-weight:600;text-decoration:none;">
						<i class="zmdi zmdi-close-circle m-r-6 fs-15"></i> Quitar filtro (Ver todos)
					</a>
					<?php } ?>
					<div class="flex-c-m stext-106 cl6 size-104 bor4 pointer hov-btn3 trans-04 m-r-8 m-tb-4 js-show-filter">
						&nbsp;&nbsp;
						<i class="icon-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-filter-list"></i>
						<i class="icon-close-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
						 Categoría &nbsp;
					</div>
				</div>
				<!-- Filter -->
				<div class="dis-none panel-filter w-full p-t-10">
					<div class="wrap-filter flex-w bg6 w-full p-lr-40 p-t-27 p-lr-15-sm">
						<div class="p-b-27 w-full">
							<div class="mtext-102 cl2 p-b-15">
								Categorías
							</div>

							<div class="flex-w p-t-4 m-r--5">
								<a href="<?= base_url() ?>tienda" class="flex-c-m stext-107 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5" style="<?= $catActivaId === 0 ? 'background:#d9741d;color:#fff !important;border-color:#d9741d;font-weight:600;' : 'color:#333;background:#fff;' ?>">
									<?= $catActivaId === 0 ? '✓ ' : '' ?>Mostrar todos
								</a>
								<?php 
									if(!empty($categoria) && count($categoria) > 0){
										foreach ($categoria as $category) {
											$isActiva = (intval($category->idcategoria) === $catActivaId);
								 ?>
								<a href="<?= base_url() ?>tienda/categoria/<?= $category->idcategoria.'/'.$category->ruta ?>" class="flex-c-m stext-107 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5" style="<?= $isActiva ? 'background:#d9741d;color:#fff !important;border-color:#d9741d;font-weight:600;' : 'color:#555;background:#fff;' ?>">
									<?= $isActiva ? '✓ ' : '' ?><?= $category->nombre ?> <span> &nbsp;(<?= $category->cantidad ?>)</span>
								</a>
								<?php 
										}
									}
								 ?>
							</div>
						</div>
					</div>
			   </div>
		</div>

		
	

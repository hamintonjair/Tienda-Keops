<hr>
<div class="container">
	<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
		<a href="<?= base_url() ?>" class="stext-109 cl8 hov-cl1 trans-04">
			Inicio
			<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
		</a>
		<span class="stext-109 cl4">
			Crear cuenta de cliente
		</span>
	</div>
</div>
<br>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-lg-8 col-xl-7 m-b-50">
			<div class="bor10 p-lr-40 p-t-30 p-b-40">
				<div class="mb-3">
					<h4 class="mtext-109 cl2 mb-1">Cuenta de Cliente</h4>
					<p class="stext-111 cl6 mb-0">Crea tu cuenta de cliente para comprar en línea y hacer seguimiento a tus pedidos.</p>
				</div>

				<ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item">
						<a class="nav-link" id="home-tab" data-toggle="tab" href="#login" role="tab" aria-controls="login" aria-selected="false">Iniciar Sesión</a>
					</li>
					<li class="nav-item">
						<a class="nav-link active" id="profile-tab" data-toggle="tab" href="#registro" role="tab" aria-controls="registro" aria-selected="true">Crear cuenta</a>
					</li>
				</ul>

				<div class="tab-content" id="myTabContent">
					<div class="tab-pane fade" id="login" role="tabpanel" aria-labelledby="home-tab">
						<br>
						<form id="formLogin">
							<div class="form-group">
								<label for="txtEmail">Usuario (Email)</label>
								<input type="email" class="form-control" id="txtEmail" name="txtEmail" required="">
							</div>
							<div class="form-group">
								<label for="txtPassword">Contraseña</label>
								<input type="password" class="form-control" id="txtPassword" name="txtPassword" required="">
							</div>
							<button type="submit" class="btn btn-primary" style="background:#d9741d;border-color:#d9741d;">Iniciar sesión</button>
						</form>
					</div>

					<div class="tab-pane fade show active" id="registro" role="tabpanel" aria-labelledby="profile-tab">
						<br>
						<form id="formRegister" data-redirect="<?= base_url(); ?>dashboard">
							<div class="row">
								<div class="col col-md-12 form-group">
									<label for="txtIdentificacion">Cédula / Identificación <span class="text-danger">*</span></label>
									<input type="text" class="form-control valid validNumber" id="txtIdentificacion" name="txtIdentificacion" placeholder="Número de documento" required="" onkeypress="return controlTag(event);">
								</div>
							</div>
							<div class="row">
								<div class="col col-md-6 form-group">
									<label for="txtNombre">Nombres <span class="text-danger">*</span></label>
									<input type="text" class="form-control valid validText" id="txtNombre" name="txtNombre" required="">
								</div>
								<div class="col col-md-6 form-group">
									<label for="txtApellido">Apellidos <span class="text-danger">*</span></label>
									<input type="text" class="form-control valid validText" id="txtApellido" name="txtApellido" required="">
								</div>
							</div>
							<div class="row">
								<div class="col col-md-6 form-group">
									<label for="txtTelefono">Teléfono <span class="text-danger">*</span></label>
									<input type="text" class="form-control valid validNumber" id="txtTelefono" name="txtTelefono" required="" onkeypress="return controlTag(event);">
								</div>
								<div class="col col-md-6 form-group">
									<label for="txtEmailCliente">Email <span class="text-danger">*</span></label>
									<input type="email" class="form-control valid validEmail" id="txtEmailCliente" name="txtEmailCliente" required="">
								</div>
							</div>
							<div class="d-flex align-items-center justify-content-between mt-2">
								<button type="submit" class="btn btn-primary" style="background:#d9741d;border-color:#d9741d;">Regístrate</button>
								<a href="<?= base_url(); ?>login" style="font-size:13px;color:#d9741d;">¿Ya tienes cuenta? Ir al Login</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

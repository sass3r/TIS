@extends('app1')
@section('head')
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
	<div class="row"> 
		<div class="col l4"></div>
		<div class="col l5 s12 m12"><br>
			<div class="card grey lighten-5">
				<div class="card-content">
					<div class="container"><br>

						<!--p>* Campos requeridos</p-->
						<div class="row">
							<form class="col l12 m12 s12" method="POST" action="/password/reset" name="form-usr" id="form-usr">
								{{csrf_field()}}
								<input type="hidden" name="token" value="{{ $token }}">
								<h2>Restablecer Contraseña</h2>
								@if (count($errors) > 0)
									<ul>
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
								@endif 
								<div class="row">
									<div class="input-field col l11 m11 s11">
										<input type="email" name="email" value="{{ old('email') }}" class="validate" required>
										<label for="email" data-error="incorrecto" data-success="correcto">Correo electr&oacute;nico *</label>
										<p class="mensaje" id="mensaje-correo">Este campo es obligatorio</p>
									</div>
									<div class="col l1 m1 s1">
										<i class="material-icons cancel" id="verificar-correo">cancel</i> 
									</div>
								</div>

								<div class="row">
									<div class="input-field col l11 m11 s11">
										<input id="password" name="password"  method="post" type="password" minlength="8" class="validate" required>
										<label for="password" data-error="incorrecto" data-success="correcto">Contrase&ntilde;a *</label>
										<p class="mensaje" id="mensaje-password">Este campo es obligatorio</p>
									</div>
									<div class="col l1 m1 s1">
												<i class="material-icons cancel" id="verificar-pass">cancel</i> 
									</div>
								</div>

								<div class="row"> 
									<div class="input-field col l11 m11 s11">
										<input id="confPasswd" name="password_confirmation"  method="post" minlength="8" type="password" class="validate" required>
										<label for="confPasswd" data-error="incorrecto" data-success="correcto">Confirmar contrase&ntilde;a *</label>
										<p class="mensaje" id="mensaje-conf-pass">Este campo es obligatorio</p>
									</div>

									<div class="col l1 m1 s1">
												<i class="material-icons cancel" id="verificar-conf-pass">cancel</i>
									</div>
								</div>
								<!--Add captcha-->

								<div class="row">

									<div class="col l6 m6 s6">
										<center>
											<button class="waves-effect waves-blue btn" type="submit" id="submit-usuario">Restablecer</button>
										</center>
									</div>

									<div class="col l6 m6 s6">
										<center>
											<a class="waves-effect waves-blue btn" href="/">Cancelar</a>                    
										</center>
									</div>

								</div>
							</form>
						</div>
					</div>      
				</div>
			</div>
		</div>
	</div>
@stop

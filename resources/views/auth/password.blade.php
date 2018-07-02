@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
  <div class="row"><br>
    <div class="col l3"></div>
    <div class="col l6 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"><br>
            <form method="POST" action="/password/email">
              {!! csrf_field() !!}<br>
              <h2>Recuperar contraseña</h2>
              <p>Por favor ingrese su correo electr&oacute;nico y le enviaremos un mensaje para restablecer su contraseña</p><br>
              @if (count($errors) > 0)
                <ul>
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              @endif

              <div class="row">
                <div class="input-field col l12 m12 s12">
                  <input type="email" name="email" value="{{ old('email') }}" class="validate" required>
                  <label for="email" data-error="wrong">Correo electr&oacute;nico *</label>
                  <p class="mensaje" id="mensaje-correo">Este campo es obligatorio</p>
                </div>
                <!--div class="col l1 m1 s1">
                  <i class="material-icons cancel" id="verificar-correo">cancel</i> 
                </div-->
              </div><br>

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
@stop

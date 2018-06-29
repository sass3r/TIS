@extends('app1')
@section('head')
<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
  <div id="modal" class="modal">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
    </div>
  </div>

  <div id="modal-text" class="modal modal-fixed-footer">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
    </div>
  </div>

  <div id="block-div" style="height: 50px; display: none;">
      <div>
      <img src="{{asset('images/spin.png')}}" style="animation: fa-spin 1s infinite steps(12);"/>
      </div>
      <div>
      <strong>Por favor espere...</strong>
      </div>
  </div>
  <br>
  <div class="row">
    <div class="col l6 offset-l3 s12 m12">
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"><br>
            <h2>Migrar registros</h2><br>
            <p>El sistema requiere la migraci&oacute;n de archivos en el orden:</p>
            <p> &Aacute;reas -> Profesionales -> Proyectos finales</p>
            <form class="form-excel" name="form-file" method="post" action="{{ url('proyecto-informatica') }}" enctype="multipart/form-data">
              {{csrf_field()}}
              <div class="row">
                <div class="col input-field s11 m11">
                  <select id="option" onchange="cambio();correccionSelect()">
                    <option value="" disabled selected><a>Seleccionar categor&iacute;a</a></option>
                    <option value="import-area"><a>&Aacute;reas</a></option>
                    <option value="import-profesional"><a>Profesionales</a></option>
                    <option value="proyecto-sistemas"><a>Proyectos finales</a></option>
                  </select>
                  <p class="mensaje" id="mensaje-categoria">Seleccione una categoría de migración</p>
                </div>
                <div class="col s1 m1">
                  <i class="material-icons check" id="verificar-categoria">check</i>
                </div>
              </div>

              <div class="row">
                <div class="file-field input-field col s11 m11">
                  <div class="btn ">
                    <span id="btn-text">Archivo</span>
                    <input type="file" id="excelFile" name="excel"  class="validate">
                  </div>

                  <div class="file-path-wrapper">
                    <input class="file-path validate" id="file-path" type="text" onchange="correccionArchivo()" placeholder= "Elija el archivo para la migraci&oacute;n" required aria-required="true">
                  </div>
                  <p class="mensaje" id="mensaje-archivo">Seleccione un archivo para la migración</p>
                  <p class="mensaje" id="mensaje-extension">La extensión del archivo no es válida</p>
                  <p class="mensaje" id="mensaje-peso">El archivo enviado no debe exceder los 3 MB</p>
                </div>
                <div class="col s1 m1">
                  <i class="material-icons check" id="verificar-archivo">check</i>
                </div>
              </div>

            </form>
          </div>
        </div>

        <div class="card-content grey lighten-5">
          <div class="row">
            <div class="col l6 m6 s6">
              <center>
                <a class="waves-effect waves-blue btn" type="submit" id="submit" method="post">Migrar</a>
              </center>
            </div>

            <div class="col l6 m6 s6">
              <center>
                <a class="waves-effect waves-blue btn col2" href="/">Cancelar</a>
              </center>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script type="text/javascript" src="{{ asset('js/migraciones/migraciones.js') }}"></script>
@stop

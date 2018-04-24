@extends('app')
@section('content')
  <div class="row">
    <div class="col l6 offset-l3 s12 m12">
      <br>
      <div class="card">
        <div class="card-content">
          <div class="container">
            <br><br>
            <h4>Migrar registros</h4>
            <br>
            <form class="form-excel"  method="post" action="{{ url('proyecto-informatica') }}" enctype="multipart/form-data">

              {{csrf_field()}}

              <div class="row">
                <div class="input-field col s12 m12">
                  <select>
                    <option value="" disabled selected>Seleccione categor&iacute;a</option>
                    <option value="1"><a class="import-area" href="#!">&Aacute;reas</a></option>
                    <option value="2"><a class="import-profesional" href="#!">Profesionales</a></option>
                    <option value="4"><a class="proyecto-sistemas" href="#!">Proyectos Sistemas</a></option>
                    <option value="3"><a class="proyecto-informatica" href="#!">Proyectos Inform&aacute;tica</a></option>  
                  </select>
                </div>   
              </div>
            
              <div class="row">
                <form action="#">
                  <div class="file-field input-field col s12 m12">
                    
                    <div class="btn ">
                      <span id="btn-text">Archivo</span>
                      <input type="file" id="excelFile" name="excel"  class="validate">
                    </div>

                    <div class="file-path-wrapper">
                      <input class="file-path validate" type="text" placeholder= "Elija el archivo para la migraci&oacute;n">
                    </div>

                  </div>
                </form>
              </div>
              <br>

            </form>
            
          </div>
        </div>

        <div class="card-content grey lighten-4">
          <div class="row">
          
            <div class="col l8 offset-l1 s6 m6">
              <a class="waves-effect waves-red btn" type="submit" id="submit"   method="post" href="/gestorDatos">Migrar</a>
            </div>
              
            <div class="col2  s6 m6">
              <a class="waves-effect waves-red btn-flat col2" href="/">Cancelar</a>
            </div>
            
          </div>        
        </div>

      </div>
    </div>
  </div>

  <script>
     $(document).ready(function() {
     $('select').material_select();
     });
  </script>

@stop

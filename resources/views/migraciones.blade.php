@extends('app')
@section('content')
            <div class="row">
              <div class="col s12 m12">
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
                          <!-- Dropdown Trigger -->
                          <a class="dropdown-button btn" href='#!' data-activates='dropdown2'>Seleccionar categor&iacute;a</a><br>
                          <!-- Dropdown Structure -->
                          <ul id="dropdown2" class="dropdown-content">
                            <li><a class="import-area" href="#!">Areas</a></li>
                            <li><a class="import-profesional" href="#!">Profesionales</a></li>
                            <li><a class="proyecto-informatica" href="#!">Proyectos Informatica</a></li>
                            <li><a class="proyecto-sistemas" href="#!">Proyectos Sistemas</a></li>
                          </ul>
                        </div>
                      </div>

                      <div class="row">
                        <div class="input-field col s12 m12">
                          <input id="excelFile" name="excel" type="file" class="validate"/>
                        </div>
                      </div>

                    </form>
                  </div>
                </div>

                <div class="card-content grey lighten-4">
                  <div class="row">
                    
                    <div class="col s6 m6">
                      <a class="waves-effect waves-red btn" type="submit" id="submit"   method="post" href="/gestorDatos">Migrar</a>
                    </div>
                    
                    <div class="col2 s6 m6">
                      <a class="waves-effect waves-red btn-flat col2" href="/">Cancelar</a>
                    </div>
                  
                  </div>        
                </div>

              </div>
            </div>
          </div>
        </div>

@stop

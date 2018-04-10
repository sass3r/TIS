@extends('app')
@section('content')
            <div class="row">
              <div class="col s6 offset-s3">
              <br>
              <div class="card">
                <div class="card-content">
                  <div class="container">
                    <br><br>
                    <h4>Migrar registros</h4>
                    <form class="form-excel"  method="post" action="{{ url('proyecto-informatica') }}" enctype="multipart/form-data">

                      {{csrf_field()}}

                      <div class="row">
                        <div class="input-field col s12">
                          <!-- Dropdown Trigger -->
                          <a class="dropdown-button btn" href='#!' data-activates='dropdown2'>Selecciona</a>
                          <!-- Dropdown Structure -->
                          <ul id="dropdown2" class="dropdown-content">
                            <li><a class="import-area" href="#!">Areas</a></li>
                            <li><a class="import-profesional" href="#!">Profesionales</a></li>
                            <li><a class="proyecto-informatica" href="#!">ProyectoInformatica</a></li>
                            <li><a class="proyecto-sistemas" href="#!">ProyectoSistemas</a></li>
                          </ul>
                        </div>
                      </div>

                      <div class="row">
                        <div class="input-field col s12">
                          <input id="excelFile" name="excel" type="file" class="validate"/>
                        </div>
                      </div>

                      <br>

                      <div class="row">
                        <div class="col s8">
                          <a id="submit-button" class="waves-effect waves-red btn-flat">Migrar</a>
                        </div>
                        <div class="col s4">
                          <a class="waves-effect waves-red btn-flat">Cancelar</a>
                        </div>
                      </div>
                      <br>

                    </form>

                  </div><!--End Container-->
                </div>
              </div>
            </div>
          </div>
        </div>

@stop

@extends('app')
@section('content')
            <div class="row">
              <div class="col s6 offset-s3">
              <br>
              <div class="card">
                <div class="card-content">
                  <div class="container">
                    <br><br>
                    <h4>Asignar Area Profesional</h4>
                    <form class="form"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">

                      {{csrf_field()}}

                      <div class="row">
                        <div class="input-field col s12">
                          <input id="profesional" name="profesional_id" type="number" class="validate"/>
                          <label for="profesional">Profesional ID:</label>
                        </div>
                      </div>

                      <div class="row">
                        <div class="input-field col s12">
                          <input id="area" name="area_id" type="number" class="validate"/>
                          <label for="area">Area ID:</label>
                        </div>
                      </div>

                      <br>

                      <div class="row">
                        <div class="col s8">
                          <input type="submit" id="submit-button" class="waves-effect waves-red btn-flat"/>
                        </div>
                        <div class="col s4">
                          <a class="waves-effect waves-red btn-flat">Cancelar</a>
                        </div>
                      </div>
                      <br>

                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

@stop

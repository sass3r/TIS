@extends('app1')
@section('content')
	<div class="row">
    <div class="col l8 offset-l2 s12 m12">
      <form class="" id="form-areas" method="post" action="{{ url('areas/registrar') }}" >
        <br>
      	{{csrf_field()}}

        <div class="row">

          <h1>Asignaci&oacute;n de tribunal</h1>

          <div class="input-field col s10 m10">
            <i class="material-icons prefix">search</i>
            <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="100"/>
            <label for="idProy">Inserte el nombre del proyecto o nombre del estudiante a buscar</label>
          </div>
          <div class="col s2 m2">
            <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
          </div>
      
          <div class="col s12 m12">
            <div class="card horizontal grey lighten-5">
              <div class="card-stacked">
                <div class="card-content s12 m12">
                  <h2>Proyectos encontrados</h2>
                  <table class="highlight responsive-table">
                    <thead>
                      <tr>
                          <th>ID</th>
                          <th>Nombre de proyecto</th>
                          <th>Estudiante</th>
                          <th>&Aacute;reas</th>
                          <th>Asignar</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr>
                        <td>$idProy</td>
                        <td>$nombProy</td>
                        <td>$nombEstud</td>
                        <td>$nombArea</td>
                        <td>
                          <p>
                            <center>
                              <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                              <label for="filled-in-box"></label>
                            </center>
                          </p>
                        </td>
                      </tr>

                      <tr>
                        <td>$idProy</td>
                        <td>$nombProy</td>
                        <td>$nombEstud</td>
                        <td>$nombArea</td>
                        <td>
                          <p>
                            <center>
                              <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                              <label for="filled-in-box"></label>
                            </center>
                          </p>
                        </td>
                      </tr>

                      <tr>
                        <td>$idProy</td>
                        <td>$nombProy</td>
                        <td>$nombEstud</td>
                        <td>$nombArea</td>
                        <td>
                          <p>
                            <center>
                              <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                              <label for="filled-in-box"></label>
                            </center>
                          </p>
                        </td>
                      </tr>

                      <tr>
                        <td>$idProy</td>
                        <td>$nombProy</td>
                        <td>$nombEstud</td>
                        <td>$nombArea</td>
                        <td>
                          <p>
                            <center>
                              <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                              <label for="filled-in-box"></label>
                            </center>
                          </p>
                        </td>
                      </tr>

                      <tr>
                        <td>$idProy</td>
                        <td>$nombProy</td>
                        <td>$nombEstud</td>
                        <td>$nombArea</td>
                        <td>
                          <p>
                            <center>
                              <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                              <label for="filled-in-box"></label>
                            </center>
                          </p>
                        </td>
                      </tr>

                      <tr>
                        <td>$idProy</td>
                        <td>$nombProy</td>
                        <td>$nombEstud</td>
                        <td>$nombArea</td>
                        <td>
                          <p>
                            <center>
                              <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                              <label for="filled-in-box"></label>
                            </center>
                          </p>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="row">
                  <div class="col l12 s12 m12">
                    <ul class="pagination">
                      <li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li>
                      <li class="active"><a href="#!">1</a></li>
                      <li class="waves-effect"><a href="#!">2</a></li>
                      <li class="waves-effect"><a href="#!">3</a></li>
                      <!--<li class="waves-effect"><a href="#!">4</a></li>
                      <li class="waves-effect"><a href="#!">5</a></li>-->
                      <li class="waves-effect"><a href="#!"><i class="material-icons">chevron_right</i></a></li>
                    </ul>
                  </div>
                </div>

                <div class="card-action">
                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" type="submit" id="submit-idp" name="submit-idp" onsubmit="validateAsigTrib.js" href="/profPropuestos" method="post">Asignar</a>
                      </center>
                    </div>
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-red col5 btn" href="/">Cancelar</a>
                      </center>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
        
  <script type="text/javascript" src="{{ asset('js/tribunales/proyectos.js') }}"></script>
@stop

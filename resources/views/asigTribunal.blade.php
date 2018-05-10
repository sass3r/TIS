@extends('app1')
@section('head')
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
	<div class="row">
    <div class="col s6 offset-s3">
      <br>
      <form class="col s12" id="form-areas" method="post" action="{{ url('areas/registrar') }}" >
        <br>
      	{{csrf_field()}}

        <div class="row">

          <h1>Asignaci&oacute;n de tribunal</h1>

          <div class="input-field col s12 ">
            <i class="material-icons prefix">search</i>
            <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="100"/>
            <label for="idProy">Inserte el nombre del proyecto o nombre del estudiante a buscar</label>
          </div>
      
          <div class="col s12">
            <div class="card horizontal">
            <div class="card-stacked">
              <div class="card-content">
                <h5>Proyectos encontrados</h5>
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

                <div class="card-action">
                  <div class="row">
                    <div class="col s6">
                      <a class="waves-effect waves-red btn" type="submit" id="submit-idp" name="submit-idp" onsubmit="validateAsigTrib.js" href="/profPropuestos" method="post">Asignar</a>
                    </div>
                    <div class="col2 ">
                      <a class="waves-effect waves-red col5 btn" href="/">Cancelar</a>
                    </div>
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
        
@stop

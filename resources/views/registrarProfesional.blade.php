@extends('app')
@section('content')
            <div class="row">
             
              <div class="col s6 offset-s3">
              <div class="card">
                <div class="card-content grey lighten-5">
                  <div class="container"> 
                    <br>
                    <h5>Registrar Profesional</h5>
                      <div class="row">
                        <form class="col s12" id="form-prof" method="post" action="{{ url('profesionales/registrar') }}">

                          {{csrf_field()}}
                          <div class="row">
                            <div class="input-field col s12">
                              <input id="firstName" method="post" oninput ="validateAddProf()" type="text" class="validate" name="nombre" data-length="50" required maxlength="50">
                              <label for="firstName">Nombre(s)</label>
                            </div>
                          </div>
                          <div class="row">
                            <div class="input-field col s6">
                              <input id="patLastname" method="post" type="text" oninput="validateProf()" class="validate" name="apellido_paterno" data-length="25" maxlength="25" required>
                              <label for="patLastname">Apellido Paterno</label>
                            </div>

                            <div class="input-field col s6">
                              <input id="matLastname" method="post" type="text" oninput="validateProf()" class="validate" name="apellido_materno" data-length="25" maxlength="25" required>
                              <label for="matLastName">Apellido Materno</label>
                            </div>
                          </div>

                          <div class="row">
                            <div class="input-field col s6">
                              <input id="ci" method="post" type="text" oninput="validateProf()" class="validate" name="ci" data-length="15" maxlength="15" required>
                              <label for="ci">CI</label>
                            </div>
                            <div class="input-field col s6">
                              <input id="phone" method="post" type="text" oninput="validateProf()" class="validate" name="phone" data-length="8" minlength="7" maxlength="8">
                              <label for="phone">Tel&eacute;fono</label>
                              
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="input-field col s12">
                              <input id="address" method="post" type="text" class="validate" name="direccion" data-length="50" maxlength="50">
                              <label for="address">Direcci&oacute;n</label>
                            </div>
                          </div>

                          <div class="row">
                            <div class="input-field col s12" >
                              <select multiple method="post" id="titulo" name="grado_academico">
                                <option value="" disabled selected>T&iacute;tulos acad&eacute;micos (Elecci&oacute;n m&uacute;ltiple)</option>
                                <option value="Lic." id="lic">Licenciatura/Lic.</option>

                                <option value="Ing." id="ing">Ingenier&iacute;a/Ing.</option>
                                <!--option value="lic">Licenciatura/Lic.</option-->
                                <option value="Msc." id="msc" >Masterado/MSc.</option>
                                <!--option value="msc">Masterado en ingenieria/MEng </option-->
                                <option value="PhD." id="phd">Doctorado/PhD.</option>
                                <label for="titulo">T&iacute;tulos</label>
                              </select>
                            </div>
                          </div>
                          
                          <div class="row">
                                <div class="file-field input-field col s12">
                                  <div class="btn red">
                                    <span>Cargar fotograf&iacute;a</span>
                                    <input id="photoFile" onclick="checkFile();" method="post" type="file" name="fotografia">
                                  </div>
                                  <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text" id="pFilePath">
                                  </div>
                                </div>
                          </div>
                          
                          <div class="row">
                            <div class="input-field col s10">
                              <input id="email"  method="post" type="email" name="email" class="validate" data-length="50" maxlength="50" required>
                              <label for="email" data-error="wrong">Correo Electr&oacute;nico</label>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="input-field col s10">
                              <input id="usrName" name="nombre_cuenta" method="post" type="text" class="validate" minlength="6"required>
                              <label for="usrName">Nombre de usuario</label>
                            </div>
                          </div>
                          <div class="row">
                            <div class="input-field col s8">
                              <input id="password" name="password"  method="post" type="password" class="validate" minlength="6" required>
                              <label for="password">Contrase&ntilde;a</label>
                            </div>
                          </div>
                          <div class="row">
                            <div class="input-field col s8">
                              <input id="confPasswd" name="confPasswd"  method="post" type="password" class="validate" minlength="6"  required>
                              <label for="confPasswd">Confirmar contrase&ntilde;a</label>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="input-field col s12">
                              <label for="textarea1">Perfil</label>
                              <textarea id="textarea1"  name="perfil"><class="materialize-textarea"></textarea>
                            </div>
                          </div>

                          <form action="#">                          

                            <ul class="collapsible" data-collapsible="accordion">
                              <!--li>
                                <div class="collapsible-header"><i class="material-icons"></i></div>
                                <div class="collapsible-body"></div>
                              </li-->
                              <li>
                                <div class="collapsible-header">
                                  <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" checked="checked" name="docente" />
                                  <label for="filled-in-box">El profesional imparte docencia en esta universidad</label> 
                                </div>
                                <div class="collapsible-body">
                                  <div class="row">
                                    <div class="input-field col s5">
                                      <input id="codSis"  method="post" name="cod_sis" method="post" type="text" class="validate" data-length="9" maxlength="9">
                                      <label for="codSis">C&oacute;digo SIS</label>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <div class="input-field col s8">
                                      <select id="cargaHoraria" name="carga_horaria" method="post">
                                        <option value=""  disabled selected>Elija una opci&oacute;n</option>
                                        <option value="Tiempo Completo" id="tc">Tiempo Completo</option>
                                        <option value="Tiempo Parcial" id="tp">Tiempo Parcial</option>
                                      </select>
                                      <label>Carga horaria</label>
                                    </div>  
                                  </div>
                                </div>
                              </li>
                            </ul>
                          </form>

                          <div class="row">
                              <!-- Switch /-->
                              <div class="switch">
                                <label>
                                  <h6 class="col s10">Habilitado para asignaci&oacute;n de tribunal</h6>
                                  <input type="checkbox" id="esAsignado" name="estado" method="post">
                                  <span class="lever"></span>
                                </label>
                              </div>  
                            </div>

                        </form>
                      </div>
                  </div> 
                </div>
                <div class="card-content grey lighten-4">
                      <div class="row">
                        <div class="col s8 push-s1">
                          <a class="waves-effect waves-red btn-flat type="submit" id="submit-profesional" name="newProf"  method="post" col5>Añadir</a>
                        </div>
                        <div class="col s4">
                          <a class="waves-effect waves-red btn-flat col5" href="editData.php">Cancelar</a>
                        </div>
                      </div>
                    </div> 
                </div>
              </div>
            </div>
          </div> 
        </div>
@stop

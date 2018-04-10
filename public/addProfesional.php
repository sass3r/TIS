<!DOCTYPE html>
    <html>
        <head>
            <title>SAT</title>
            <!--Import Google Icon Font-->
            <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
            <!--Import materialize.css-->
            <link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/>
            
            <!-- Compiled and minified CSS -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/css/materialize.min.css">
            <script type="text/javascript"> src = "https://code.jquery.com/jquery-2.1.1.js"</script>
            <!-- Compiled and minified JavaScript -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/js/materialize.min.js"></script>
          
            <!--Let browser know website is optimized for mobile-->
            <meta http-equiv="Content-Type" content="text/html" name="viewport" charset="utf8"content="width=device-width, initial-scale="1.0"/>
      
        </head>
        <body>
           <header>  
                <!-- Navbar --> 
                  <nav>
                    <div class="nav-wrapper indigo darken-2">
                      <div class="col2 s12  left-2">
                        <div class="container">
                          <a href="#" class="brand-logo"><i class=" material-icons">school</i>
                                    SAT
                          <!--span class="regular-text">  | Sistema de asignacion de tribunal a proyectos de grado</span-->
                          </a>
                        </div>
                        <ul id="nav-mobile" class="right hide-on-med-and-down">
                          <li><a href="migrate.html">Migrar registros</a></li>
                          <!--li><a href="badges.html">Asignar tribunal</a></li-->
                          <li><a href="editData.html">Gestor de datos</a></li>
                
                          <!-- Dropdown Trigger -->
                          <li><a class="dropdown-button" href="#!" data-activates="dropdown1"><i class="material-icons right">perm_identity</i></a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Dropdown Structure -->
                    <ul id="dropdown1" class="dropdown-content">
                      <li><a href="#!" class="red-text">Editar cuenta</a></li>
                      <li class="divider"></li>
                      <li><a href="#!" class="red-text">Cerrar sesi&oacute;n</a></li>
                    </ul>
                  </div>
                </nav>  
              </header> 
            <div class="row">
             
              <div class="col s6 offset-s3">
              <div class="card">
                <div class="card-content grey lighten-5">
                  <div class="container"> 
                    <br>
                    <h5>Registrar Profesional</h5>
                      <div class="row">
                        <form class="col s12" method="post" onsubmit="validateAddProf()">
                          <div class="row">
                            <div class="input-field col s12">
                              <input id="firstName" method="post" oninput ="validateAddProf()" type="text" class="validate" name="firstName" data-length="50" required maxlength="50">
                              <label for="firstName">Nombre(s)</label>
                            </div>
                          </div>
                          <div class="row">
                            <div class="input-field col s6">
                              <input id="patLastname" method="post" type="text" oninput="validateProf()" class="validate" name="patLastname" data-length="25" maxlength="25" required>
                              <label for="patLastname">Apellido Paterno</label>
                            </div>

                            <div class="input-field col s6">
                              <input id="matLastname" method="post" type="text" oninput="validateProf()" class="validate" name="matLastname" data-length="25" maxlength="25" required>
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
                              <input id="address" method="post" type="text" class="validate" name="profAddress" data-length="50" maxlength="50">
                              <label for="address">Direcci&oacute;n</label>
                            </div>
                          </div>

                          <div class="row">
                            <div class="input-field col s12" >
                              <select multiple method="post" id="acadGrades">
                                <option value="" disabled selected>T&iacute;tulos acad&eacute;micos (Elecci&oacute;n m&uacute;ltiple)</option>
                                <option value="lic" id="lic">Ingenier&iacute;a/Ing. y Licenciatura/Lic.</option>
                                <!--option value="lic">Licenciatura/Lic.</option-->
                                <option value="msc" id="msc" >Masterado/MSc.</option>
                                <!--option value="msc">Masterado en ingenieria/MEng </option-->
                                <option value="phd" id="phd">Doctorado/PhD.</option>
                                <label for="address">T&iacute;tulos</label>
                              </select>
                            </div>
                          </div>
                          
                          <div class="row">
                                <div class="file-field input-field col s12">
                                  <div class="btn red">
                                    <span>Cargar fotograf&iacute;a</span>
                                    <input id="photoFile" onclick="checkFile();" method="post" type="file" name="photoFile">
                                  </div>
                                  <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text" id="pFilePath">
                                  </div>
                                </div>
                          </div>
                          
                          <div class="row">
                            <div class="input-field col s10">
                              <input id="email"  method="post" type="email" class="validate" data-length="50" maxlength="50" required>
                              <label for="email" data-error="wrong">Correo Electr&oacute;nico</label>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="input-field col s10">
                              <input id="usrName" name="usrName" method="post" type="text" class="validate" minlength="6"required>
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
                              <textarea id="textarea1"  name="textarea1"><class="materialize-textarea"></textarea>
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
                                  <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" checked="checked" name="esDocente" />
                                  <label for="filled-in-box">El profesional imparte docencia en esta universidad</label> 
                                </div>
                                <div class="collapsible-body">
                                  <div class="row">
                                    <div class="input-field col s5">
                                      <input id="codSis"  method="post" name="codSis" method="post" type="text" class="validate" data-length="9" maxlength="9">
                                      <label for="codSis">C&oacute;digo SIS</label>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <div class="input-field col s8">
                                      <select id="cargaHoraria" method="post">
                                        <option value=""  disabled selected>Elija una opci&oacute;n</option>
                                        <option value="1" id="tc">Tiempo Completo</option>
                                        <option value="2" id="tp">Tiempo Parcial</option>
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
                                  <input type="checkbox" id="esAsignado" method="post">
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
                          <a class="waves-effect waves-red btn-flat href="assignAreaProf.php" type="submit" name="newProf"  method="post" onsubmit ="validateAddProf.js" col5 href="editData.php">Añadir</a>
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
      
    </body>
    <footer class="page-footer #d32f2f red darken-2">
      <div class="footer-copyright">
        <div class="container">
            <a class="grey-text text-lighten-4 right" href="#!">© 2018 CS-UMSS</a>
        </div>
      </div>
    </footer>
        <!--JavaScript at end of body for optimized loading-->
            <script type="text/javascript" src="js/jquery.js"></script>       
            <script type="text/javascript" src="js/materialize.min.js"></script>
            <!--script type="text/javascript" src="/js/validateProf.js"></script-->
            
            
            
            
</html>
          
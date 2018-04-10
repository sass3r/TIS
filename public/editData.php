<!DOCTYPE html>
    <html>
        <head>
            <title>SAT-Inicio</title>
            <!--Import Google Icon Font-->
            <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
            <!--Import materialize.css-->
            <link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/> 
            <!-- Compiled and minified CSS -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/css/materialize.min.css">
            <script type="text/javascript">
              src = "https://code.jquery.com/jquery-2.1.1.min.js"
            </script>
            <!-- Compiled and minified JavaScript -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/js/materialize.min.js"></script>
            <!--Let browser know website is optimized for mobile-->
            <meta name="viewport" http-equiv="Content-Type" content="text/html" charset="utf8"content="width=device-width, initial-scale="1.0"/>
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="description" content="Sistema de asignacion de tribunal, para defensa de proyectos finales de grado de las carreras de Lic. Informatica y Lic. Sistemas en la Universidad Mayor De San Simon">
            <meta name="keywords" content="asignacion de tribunal, umss, proyectos finales de grado, Lic. Informatica, Lic. Sistemas">
      
        </head>
        <body>
            <header>  
                <!-- Navbar --> 
                  <nav>
                       <div class="nav-wrapper indigo darken-2">
                        <div class="col2 s12 m12 l12 left-2">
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
                                <li>
                                  <a class="dropdown-button" href="#!" data-activates="dropdown1">Iniciar sesi&oacute;n
                                    <i class="material-icons right">perm_identity</i>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>

                        <!-- Dropdown Structure -->
                        <ul id="dropdown1" class="dropdown-content">
                          <li><a href="#!" class="red-text">Editar cuenta</a></li>
                          <li class="divider"></li>
                          <li><a href="#!" class="red-text">Cerrar sesi&oacuten</a></li>
                        </ul>
                        
                    </nav>
                </div>  
            </header> 
            <main>
              <div class="container">
                  <br><br><br>
                  <center><h4>Gestor de datos</h4></center>
                  <br><br>
                  <div class="row">
                    
                    <div class="col s4">
                      <div class="row">
                        <div class="col s12">
                          <div class="card grey lighten-4">
                            <div class="card-content">
                              <center><i class="material-icons large">add</i></center>
                              <center><a href="addArea.php">Registrar &aacute;rea</a></center>
                            </div>
                            <div class="card-action">
                              
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col s4">
                      <div class="row">
                        <div class="col s12">
                          <div class="card grey lighten-4">
                            <div class="card-content">
                              <center><i class="material-icons large">group_add</i></center>
                              <center><a href="addProfesional.php">Registrar profesional</a></center>
                            </div>
                            <div class="card-action">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col s4">
                      <div class="row">
                        <div class="col s12">
                          <div class="card grey lighten-4">
                            <div class="card-content">
                              <center><i class="material-icons large">check</i></center>            
                              <center><a href="asignAreaProf.php">Asignar &aacute;rea a profesionales</a></center>
                            </div>
                            <div class="card-action">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </main> 
		    </body>
        <br><br><br><br>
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
          <script>
            $( document ).ready(function(){
              $(".button-collapse").sideNav();
            });
          </script>

          <script>
            $(document).ready(function(){
              $('.parallax').parallax();
            }); 
          </script>
  </html>
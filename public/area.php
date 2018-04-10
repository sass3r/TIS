<!DOCTYPE html>
    <html>
        <head>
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
            <title>SAT-&Aacute;reas</title>
      
        </head>
        <body>
            <header>  
                <!-- Navbar -->
                <div class="navbar-fixed"> 
                    <nav>
                          <div class="nav-wrapper indigo darken-2">

                            <div class="col s12 m12 l12 ">
                              <a href="#" class="brand-logo left regular-text"><i class="material-icons">details</i>
                                SAT  
                              </a>

                              <div class="header-search-wrapper hide-on-med-and-down sideNav-lock">
                                <i class="material-icons">search</i>
                                <input type="text" name="Search" class="header-search-input z-depth-2" placeholder="Buscar un &aacuterea">
                              </div>

                              <ul id="nav-mobile" class="right hide-on-med-and-down">
                                <li><a href="sass.html">Migrar Registros</a></li>
                                <li><a href="badges.html">Asignar tribunal</a></li>
                                <li><a href="sass.html">Gestor de datos</a></li>
                                <!-- Dropdown Trigger -->
                                <li><a class="dropdown-button" href="#!" data-activates="dropdown1"><i class="material-icons right">perm_identity</i></a></li>
                              </ul>

                            </div>
                          </div>
                          <!-- Dropdown Structure -->
                        <ul id="dropdown1" class="dropdown-content">
                          <li><a href="#!" class="red-text">Editar cuenta</a></li>
                          <li class="divider"></li>
                          <li><a href="#!" class="red-text">Cerrar sesi&oacute;n</a></li>
                        </ul>
                        
                    </nav>
                </div>  
            </header>  
            
            <main>
                <div class="row">
                    <div class="card large  col s8">
                      <table>
                        <thead>
                          <tr>
                              <th>C&oacute;digo</th>  
                              <th>&Aacute;rea</th>
                              <th>Descripci&oacute;n</th>
                              <th>Procedencia de &Aacute;rea</th>
                          </tr>
                        </thead>

                        <tbody>
                          <tr>
                            <td>$idArea</td>
                            <td>$areaName</td>
                            <td>$description</td>
                            <td>$originArea</td>
                          </tr>
                        </tbody>

                      </table>     
                    </div>
                </div>

            </main>

        </body>
        
        <footer class="page-footer #d32f2f red darken-2">
          <div class="footer-copyright">
            <div class="container">© 2018 CS-UMSS
                <a class="grey-text text-lighten-4 right" href="#!">Soporte</a>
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
  </html>
        



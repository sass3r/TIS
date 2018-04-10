<!DOCTYPE html>
    <html>
        <head>
            <title>SAT-A&tilde;adir &acute;rea</title>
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
            <meta http-equiv="Content-Type" content="text/html" name="viewport" charset="utf8"content="width=device-width, initial-scale="1.0"/>
      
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
                        <li><a href="migrate.php">Migrar registros</a></li>
                        <!--li><a href="badges.html">Asignar tribunal</a></li-->
                        <li><a href="editData.php">Gestor de datos</a></li>
              
                        <!-- Dropdown Trigger -->
                        <li><a class="dropdown-button" href="#!" data-activates="dropdown1">Iniciar sesi&oacute;n<i class="material-icons right">perm_identity</i></a></li>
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
              <br>
              <div class="card">
                <div class="card-content grey lighten-4 ">
                  <div class="container"> 
                    <br><br>
                    <h4 col s1>Registrar &aacute;rea</h4>
                    
                    <form class="col s12" method="post">
                      
                      <div class="row">
                        <div class="input-field col s12">
                          <input id="arName"  method="post" type="text" name="areaName" class="validate" data-length="250"/>
                          <label for="arName">Nombre</label>
                        </div>
                      </div>
                      

                        <div class="row">
                          <div class="col s12">
                            <div class="card col s12">
                              <div class="card-content white-text">
                                  <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" name="esSubarea" checked="checked"/>
                                  <label for="filled-in-box">&Eacute;sta es una sub&aacute;rea</label>
                              </div>
                            <div class="card-action">
                                 <input id="areaOrigin"  method="post" type="text" name="originArea" class="validate">
                                 <label for="areaOrigin">&Aacute;rea de origen</label>
                            </div>
                          </div>
                        </div>
                      </div>
                      

                      <div class="row">
                        <div class="input-field col s12">
                          <textarea id="textarea1"  method="post" name="areaDescription" class="materialize-textarea"></textarea>
                          <label for="textarea1">Descripci&oacute;n</label>
                        </div>
                      </div></form>

                      <br>

                      <div class="row">
                        <div class="col s8">
                          <a class="waves-effect waves-red btn-flat" type="submit" href="editData.php" onsubmit="validateArea.js" name="addArea">A&ntilde;adir</a>
                        </div>
                        <div class="col s4">
                          <a class="waves-effect waves-red btn-flat" href="main.php"> Cancelar</a>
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
          
          <script>
              $(document).ready(function() {
                $('select').material_select();
                //$('select').material_select('destroy');
              });
            </script>


          <script>
            $( document ).ready(function(){
              $(".button-collapse").sideNav();
            });
          </script>
          
          <!--ScriptChips-->
            <script>

            $(document).ready(() => {

            var chip = {
                      tag: 'chip content',
                      id: 1, //optional
                    };
            
            $('.chips-autocomplete').material_chip({
              autocompleteOptions: {
                data: {
                  'Apple': null,
                  'Microsoft': null,
                  'Google': null
                },
                limit: Infinity,
                minLength: 1
              }
            });
            
            $('.chips').on('chip.add', function(e, chip){
              // you have the added chip here
            });

            $('.chips').on('chip.delete', function(e, chip){
              // you have the deleted chip here
            });

            /* $('.chips').on('chip.select', function(e, chip){
                // you have the selected chip here
               });
            */

            $('.chips-initial').material_chip('data');
          }
                  
          </script>

<script type="text/javascript" src="js/jquery.js"></script>      
            
            <script type="text/javascript" src="js/materialize.min.js"></script>
            
            <script>
              $( document ).ready(function(){
                $(".button-collapse").sideNav();
              });
            </script>
            
            <script>
              $(document).ready(function() {
                $('input#input_text, textarea#textarea1').characterCounter();
              });
            </script>

            <script>
              $(document).ready(function() {
                $('select').material_select();
                //$('select').material_select('destroy');
              });
            </script>

            <script>
              $(document).ready(function(){
                $('.collapsible').collapsible();
                /*
                  $('.collapsible').collapsible({
                  accordion: false, // A setting that changes the collapsible behavior to expandable instead of the default accordion style
                  onOpen: function(el) { alert('Open'); }, // Callback for Collapsible open
                  onClose: function(el) { alert('Closed'); } // Callback for Collapsible close
                });
                */
              });

            </script>

  

  </html>
        
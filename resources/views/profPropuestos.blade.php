@extends('app1')
@section('content')
<div class="main"> 
	<div class="row">
    <div class="col l2"></div>
    <div class="col l7 s12 m12">
      <br>
      {{csrf_field()}}
      <h1>Profesionales propuestos</h1>
        <div class="row">
          <div class="input-field col l9 s12 m12">
            <i class="material-icons prefix">search</i>
            <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" class="autocomplete" autocomplete="off">
            <label for="autocomplete-profesional">Buscar profesional</label>
            <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
          </div>
        </div>

        <form class="form" id="form-asignar"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">
          <div class="card horizontal grey lighten-5">
            <div class="card-stacked">
              <div class="card-content">
             
                <table class="highlight responsive-table">
                  <div class="row"> 
                    <div class="col l9 s12 m12"> 
                      <h2>Profesionales habilitados</h2>
                    </div>
                    
                    <!--<div class="col l3 s12 m12">
                      <div class="row"> 
                        <a href="#" data-activates="slide-out-r"> 
                          <h2>Ver detalles <i class="material-icons">chevron_right</i></h2> 
                        </a>
                      </div>
                    </div>-->
                    
                  </div>
                  <thead>
                    <tr>
                        <th>ID profesional</th>
                        <th>Nombre</th>
                        <th>N° Proyectos asignados</th>
                        <th>Asignar</th>
                    </tr>
                  </thead>

                  <tbody>
                    <tr>
                      <td>$idProf</td>
                      <td>$nombProf</td>
                      <td>$nAsig</td>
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
                
                <div class="row">
                  <center>
                  <div class="col l12 m12 s12">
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
                  </center>
                </div>
              
                <div class="card-content">
                  <div class="row">    
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" type="submit" id="submit" href="/" method="post">Asignar</a>
                      </center>
                    </div>
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn col2" href="/gestorDatos">Cancelar</a>
                      </center>
                    </div>
                  </div>       
                </div> 

              </div>
            </div>
          </div>
        </form>
    </div>

      
      <div class="col l3 s10 m10">

        <!--<ul id="slide-out-r" class="side-nav fixed right">-->
        <ul id="slide-out-r" class="side-nav fixed right">
          <li>
              <div class="container">
                <h3>Proyecto a designar:</h3>
                <p>$nombProy</p>
              </div>
          </li>
      
          <li><div class="divider"></div></li>
          <br><!--hr-->  
          <li>
            <div class="container"> 
              <h6>Estudiante(s):</h6>
              <div class=nav-div>
                <p>$nombEstud</p>
                <p>$nombEstud</p>
              </div>
            </div>
          </li>
          
          <li><div class="divider"></div></li>
          
           <li>
            <div class="container">
              <h6>Tutor(es):</h6>
              <p>$nombtutor</p>
            </div>
          </li>
          <!--<li>
              <div class="container"> 
                <article>*Los tutores no estan habilitados para la designaci&oacute;n de tribunal</article>  
              </div>
          </li>-->
          
          <li><div class="divider"></div></li>
          
          <li>
              <div class="container">
                  <br>
                  <h6>Tribunal Asignado</h6>
                  <p>sin asignar</p>
                  <p>$nombProf</p>
              </div>  
          </li>



          <li><div class="divider"></div></li>
          <br>  
          <li>
            <div class="container"> 
              <h6>Proyectos sin asignaci&oacute;n:</h6>
              <p>$numProy</p>
            </div>
          </li>

          <!--<li><div class="divider"></div></li>
          <li><br>  
              <div class="container">
                  <a href="profPropuestos"><i class="material-icons">chevron_left</i></a>
              </div>  
          </li>-->
           
        </ul>
      </div>
    </div>
    </div>
  </div>
</div>

<!--<script>
  $(document).ready(function(){  
    // Initialize collapse button
    $(".button-collapse").sideNav();
    
    // Initialize collapsible (uncomment the line below if you use the dropdown variation)
    //$('.collapsible').collapsible();
     $('.button-collapse').sideNav({
        menuWidth: 300, // Default is 300
        edge: 'right', // Choose the horizontal origin
        closeOnClick: true, // Closes side-nav on <a> clicks, useful for Angular/Meteor
        draggable: true, // Choose whether you can drag to open on touch screens,
        onOpen: function(el) { /* Do Stuff* / }, // A function to be called when sideNav is opened*/
        onClose: function(el) { /* Do Stuff* / }, // A function to be called when sideNav is closed*/
      }
    );

    // Show sideNav
    $('.button-collapse').sideNav('show');
    // Hide sideNav
    $('.button-collapse').sideNav('hide');
    // Destroy sideNav
    $('.button-collapse').sideNav('destroy');
  
  });       
</script>
<script>
  var activada;
  var desactivada;
  $(function() {
    activada=$("[data-activates=slide-out-l]").sideNav();
    desactivada=$("[data-activates=slide-out-r]").sideNav({
      edge: 'right'
    });
  });
</script>-->
        
@stop

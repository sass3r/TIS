@extends('app')
@section('content')
	
	<div class="row">
    <div class="col l8 offset-l2 s12 m12">
      <br><br>
      
      {{csrf_field()}}
      <div class="container col l10  offset-l1  s12 m12">
        <h5>Profesionales propuestos</h5>
        <div class="row">
          <div class="input-field col l9 s12 m12">
            <i class="material-icons prefix">search</i>
            <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" class="autocomplete" autocomplete="off">
            <label for="autocomplete-profesional">Buscar profesional</label>
            <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
          </div>
        </div>
      </div>

      <div class="col l8 offset-l1 s12 m12">
       <form class="form" id="form-asignar"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">
        <div class="card horizontal">
          <div class="card-stacked">
            <div class="card-content">
             
                <table class="highlight responsive-table">
                  <h2>Profesionales habilitados</h2>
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
            
              <div class="card-content">
                <div class="row">
                  <div class="col l4 s6 ">
                    <a class="waves-effect waves-blue btn" type="submit" id="submit" href="/" method="post">Asignar</a>
                  </div>
                  <div class="col2 l8 ">
                    <a class="waves-effect waves-red btn col2" href="/gestorDatos">Cancelar</a>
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
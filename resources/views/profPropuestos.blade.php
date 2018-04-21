@extends('app')
@section('content')
	
	<div class="row">
        <div class="col s10 offset-s1">
          <br>
          <div class="card">
            <div class="card-content">
              <div class="container">
                <br><br>
                <h5>Profesionales propuestos</h5>
                <form class="form" id="form-asignar"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">

                  {{csrf_field()}}
                  <div class="row">
          			    <div class="input-field col s12">
          			      <i class="material-icons prefix">search</i>
          			      <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" class="autocomplete" autocomplete="off">
          			      <label for="autocomplete-profesional">Buscar profesional</label>
          			      <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
          			    </div>
                  </div>

        		  <div>
        		  	
        		  	 <ul class="collection with-header">
				        <li class="collection-header"><h5>Profesionales habilitados</h5></li>
				       
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				     	
				     	<li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				        
				        <li class="collection-item">
				        	<div>Alvin<a href="#!" class="secondary-content"><i class="material-icons">send</i></a></div></li>
				     
				     </ul>
            

        		  </div>

                  <br>
                    <div class="row">
                      <div class="col s6">
                        <a class="waves-effect waves-red btn" type="submit" id="submit" href="/gestorDatos" method="post">Asignar</a>
                      </div>
                      <div class="col2">
                        <a class="waves-effect waves-red  btn" href="/">Cancelar</a>
                      </div>
                    </div>
                  <br>
                  
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
@stop
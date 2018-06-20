<?php
/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/
use App\Area;
use App\Profesional;
use App\Titulo;
use Silber\Bouncer\BouncerFacade;

Route::get('/', function () {
    if(Auth::guest()){
        return Redirect::to('login');
    } else {
        return Redirect::to('inicio');
    }
});

Route::get('/home', function () {
    if(Auth::guest()){
        return Redirect::to('login');
    } else {
        return Redirect::to('inicio');
    }
});

Route::get('inicio', function () {
    if(Auth::guest()){
        return Redirect::to('login');
    } else {
    	$usuario = Auth::user();
    	$nombreUsuario = $usuario->name;
        return view('inicio',compact('nombreUsuario'));
    }
});


Route::get('login',function () {
    return view('login');
})->middleware('guest');

Route::get('asigTribunal', function () {
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('asigTribunal',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});
//****Vista no encontrada****
Route::get('asigTribunal/proponerTrib', function () {
    return view('proponerTrib');
});

Route::get('gestorDatos', function () {
    if(Auth::guest()){
        return Redirect::to('login');
    }else{
        $usuario = Auth::user();
        $nombreUsuario = $usuario->name;
        return view('gestorDatos',compact('nombreUsuario'));
    }
});
//****Ruta innecesaria****
Route::get('profPropuestos', function () {
    return view('profPropuestos');
});
//***Ruta innecesaria***
Route::get('registrarArea',function(){
    return view('registrarArea');
});

Route::get('registrarProfesional',function(){
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('registrarProfesional',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('migraciones', function (){
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('migraciones',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('proyecto', function () {
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('welcome');
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('profesionales/asignar-area', function () {
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('asignacionAreaProfesional',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('profesionales/registrarRenuncia',function(){
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('registrarRenuncia',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('areas/registrar',function(){
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('registroArea',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('registrarCulminacionProyecto',function(){
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('culminacion',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

Route::get('registrarUsuario',function(){
    $respuesta;
	if(Auth::guest()){
		$respuesta =  Redirect::to('login');
	}else{
		$usuario = Auth::user();
		$nombreUsuario = $usuario->name;
		if(Bouncer::is($usuario)->an('administrador'))
			$respuesta = view('registrarUsuario',compact('nombreUsuario'));
		else
			$respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});

///
Route::get('registrarResponsable',function(){
    $respuesta;
    if(Auth::guest()){
        $respuesta =  Redirect::to('login');
    }else{
        $usuario = Auth::user();
        $nombreUsuario = $usuario->name;
        if(Bouncer::is($usuario)->an('administrador'))
            $respuesta = view('registrarResponsable',compact('nombreUsuario'));
        else
            $respuesta = view('accesoDenegado',compact('nombreUsuario'));
    }
    return $respuesta;
});
///

Route::get('renuncias',function(){
    if(Auth::guest()){
        return Redirect::to('login');
    }else{
        $usuario = Auth::user();
        $nombreUsuario = $usuario->name;
        return view('renuncias',compact('nombreUsuario'));
    }
});

Route::get('proyectosAsignados',function(){
    if(Auth::guest()){
        return Redirect::to('login');
    }else{
        $usuario = Auth::user();
        $nombreUsuario = $usuario->name;
        return view('proyectosAsignados',compact('nombreUsuario'));
    }
});

Route::get('m404',function(){
    if(Auth::guest()){
        return Redirect::to('login');
    }else{
        $usuario = Auth::user();
        $nombreUsuario = $usuario->name;
        return view('m404',compact('nombreUsuario'));
    }
});


/****************************************************/
//funciones
//Route::get('relacionarProfesionalTutor','ControllerExceptuarTutor@relacionarProfesionalTutor');
Route::get('exlucionTutor/{codigo}','ControllerAsignacionTribunal@exceptuarTutores');
Route::get('renuncia/{tituloproyecto}','ControllerAsignacionTribunal@renunciaTribunal');// exceptua renuncia
Route::get('profesional-proyecto/{codigo}','ControllerProfesional@proyectosDeprofesional');
Route::get('renuncia/proyecto/{nomProfesional}/{pagina}','ControllerRenunciaTribunal@buscarProfesional');
Route::get('carga/profesional/{nomProfesional}/{pagina}','ControllerAsignacionTribunal@buscarProfesional');
Route::get('verificar/renuncia/{indiceProf}/{idProy}','ControllerOfertaTribunal@verificarRenunciante');
Route::get('verificar/culminado/{indiceProy}','ControllerAsignacionTribunal@verificarProyectoCulminado');
Route::get('prueba/proyecto/{id}','ControllerRenunciaTribunal@proyectoEstudiante');
Route::get('prueba/tutor/{id}','ControllerRenunciaTribunal@proyectoTutor');
Route::get('prueba/tribunal/{id}','ControllerRenunciaTribunal@proyectoTribunal');
/*******************************************************************************************/
Route::get('areas/search/{param}','ControllerArea@buscar');
Route::get('profesionales/search/{param}','ControllerProfesional@buscar');
Route::get('proyectos/search/{param}/{param1}','ControllerProyectoFinal@buscar');
Route::get('proyectos/estudiantes/{param}/{param1}','ControllerProyectoFinal@buscarEstudiante');
Route::get('proyectos/buscar/{param}/{param1}','ControllerAsignacionTribunal@buscar');
Route::get('culminacion/buscar/{param}/{param1}','ControllerCulminacionproyecto@buscarProyectos');
//****************************************************************************************
Route::post('profesionales/registrar','ControllerProfesional@registrar');
Route::post('areas/registrar','ControllerArea@crear');
Route::post('profesionales/asignar-area','ControllerAsignaArea@store');
Route::post('import-area', 'ControllerArea@importarExcel');
Route::post('import-profesional', 'ControllerProfesional@importarExcel');
//*****************************************************************************
Route::post('proyecto/terminado','ControllerCulminacionproyecto@proyectoTerminado');
//Route::get('proyecto/terminado/{id}','ControllerCulminacionproyecto@proyectoTerminado');
Route::get('proyecto/detalles/{id}','ControllerAsignacionTribunal@proyecto');
Route::get('proyecto/terminado/buscar/{param}/{param1}','ControllerCulminacionproyecto@buscar');
Route::get('proyecto/pendientes','ControllerCulminacionproyecto@obtenerProyectosPendientes');
//*****************************************************************************
//Migracion de Proyectos
Route::post('proyecto-informatica', 'ControllerProyectoFinal@importarExcelCarrera');
Route::post('proyecto-sistemas', 'ControllerProyectoFinal@importarExcelCarrera');
Route::post('asignarTribunal','ControllerAsignacionTribunal@crear');
//Route::post('');

//oferta profesionales
Route::get('/oferta/{param}','ControllerOfertaTribunal@index')->name(10)->middleware('auth');
Route::get('/culminar/{param}','ControllerCulminacionproyecto@index')->name(10)->middleware('auth');
Route::post('usuarios/registrar','Auth\AuthController@postRegister');
Route::post('auth/login', 'Auth\AuthController@postLogin');
Route::get('auth/logout', 'Auth\AuthController@getLogout');
//Password reset link request routes
Route::get('password/email','Auth\PasswordController@getEmail');
Route::post('password/email','Auth\PasswordController@postEmail');
//Password reset routes...
Route::get('password/reset/{token}','Auth\PasswordController@getReset');
Route::post('password/reset','Auth\PasswordController@postReset');
Route::get('obtenerOferta/{param}/{pagina}','ControllerOfertaTribunal@obtenerOferta');
Route::get('/profesionales/renuncia/{idProf}/{idProy}','ControllerRenunciaTribunal@index')->name(10)->middleware('auth');
Route::get('/renuncia/detalles/{idProy}/{idProf}','ControllerRenunciaTribunal@proyectoDetalles')->middleware('auth');
Route::post('profesionales/renuncia/registrar','ControllerRenunciaTribunal@registroRenuncia');
Route::get('tribunales/detalles/{param}','ControllerOfertaTribunal@obtenerDetallesProf');
Route::post('responsable/registrar','ControllerResponsable@registrarResponsable');

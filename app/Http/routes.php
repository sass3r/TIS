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

Route::get('/', function () {
    return view('index');
});

Route::get('asigTribunal', function () {
    return view('asigTribunal');
});

Route::get('asigTribunal/proponerTrib', function () {
    return view('proponerTrib');
});

Route::get('gestorDatos', function () {
    return view('gestorDatos');
});

Route::get('profPropuestos', function () {
    return view('profPropuestos');
});

Route::get('registrarArea',function(){
    return view('registrarArea');
});

Route::get('registrarProfesional',function(){
    return view('registrarProfesional');
});

Route::get('migraciones', function (){
    return view('migraciones');
});

Route::get('proyecto', function () {
    return view('welcome');
});

Route::get('profesionales/asignar-area', function () {
    return view('asignacionAreaProfesional');
});

Route::get('profesionales/asignar-area', function () {
    return view('asignacionAreaProfesional');
});

Route::get('profesionales/registrar',function(){
    return view('registrarProfesional');
});

Route::get('profesionales/registrarRenuncia',function(){
    return view('registrarRenuncia');
});

Route::get('areas/registrar',function(){
    return view('registroArea');
});

Route::get('registrarCulminacionProyecto',function(){
    return view('registrarCulminacionProyecto');
});

Route::get('registrarUsuario',function(){
    return view('registrarUsuario');
});

Route::get('renuncias',function(){
    return view('renuncias');
});

Route::get('inicio',function(){
    return view('/inicio');
});

Route::get('proyectosAsignados',function(){
    return view('/proyectosAsignados');
});


/****************************************************/
//funciones
//Route::get('relacionarProfesionalTutor','ControllerExceptuarTutor@relacionarProfesionalTutor');
Route::get('exlucionTutor/{codigo}','ControllerAsignacionTribunal@exceptuarTutores');
Route::get('renuncia/{tituloproyecto}','ControllerAsignacionTribunal@renunciaTribunal');// exceptua renuncia
Route::get('profesional-proyecto/{codigo}','ControllerProfesional@proyectosDeprofesional');
Route::get('mostrar-renuncia/{idProfesional}','ControllerRenunciaTribunal@renunciaProyectoProfesional');
Route::get('carga-horaria/{idProfesional}','ControllerAsignacionTribunal@cargaHoraria');
/****************************************************/
Route::get('areas/search/{param}','ControllerArea@buscar');
Route::get('profesionales/search/{param}','ControllerProfesional@buscar');
Route::get('proyectos/search/{param}/{param1}','ControllerProyectoFinal@buscar');
Route::post('profesionales/registrar','ControllerProfesional@crear');
Route::post('areas/registrar','ControllerArea@crear');
Route::post('profesionales/asignar-area','ControllerAsignaArea@store');
Route::post('import-area', 'ControllerArea@importarExcel');
Route::post('import-profesional', 'ControllerProfesional@importarExcel');
//*****************************************************************************
//Migracion de Proyectos
Route::post('proyecto-informatica', 'ControllerProyectoFinal@importarExcelCarrera');
Route::post('proyecto-sistemas', 'ControllerProyectoFinal@importarExcelCarrera');
Route::post('asignarTribunal','ControllerAsignacionTribunal@crear');

//oferta profesionales
Route::get('/oferta/{param}', 'ControllerOfertaTribunal@index')->name(10);
Route::post('usuarios/registrar','Auth\AuthController@postRegister');
Route::post('auth/login', 'Auth\AuthController@postLogin');

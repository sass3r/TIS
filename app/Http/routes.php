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
    return view('migraciones');
});

//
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

/*trial to erase*/

Route::get('registrarArea',function(){
    return view('registrarArea');
});

Route::get('registrarProfesional',function(){
    return view('registrarProfesional');
});

/*end changes*/
//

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

Route::get('areas/registrar',function(){
    return view('registrarArea');

});

Route::get('areas/search/{param}','ControllerArea@search');
Route::get('profesionales/search/{param}','ControllerProfesional@search');
Route::post('profesionales/registrar','ControllerProfesional@create');
Route::post('areas/registrar','ControllerArea@create');
Route::post('profesionales/asignar-area','ControllerAsignaArea@store');
Route::post('import-area', 'ControllerArea@importarCSV');
Route::post('import-profesional', 'ControllerProfesional@importarCSV');
Route::post('proyecto-informatica', 'ControllerProyectoFinal@importarCSVinformatica');
Route::post('proyecto-sistemas', 'ControllerProyectoFinal@importarCSVsistemas');
/*
Route::get('areas',function(){
    $areas = Area::whereNull('subarea_id')->get();
    dd($areas);

});

<<<<<<< HEAD
Route::post('/import-area', 'ControllerArea@importarCSV');
Route::post('/import-profesional', 'ControllerProfesional@importarCSV');
Route::post('/proyecto-sistemas', 'ControllerProyectoFinal@importarCSVsistemas');
Route::post('/proyecto-informatica', 'ControllerProyectoFinal@importarCSVinformatica');
/*
=======
>>>>>>> 97da06e922f24cc427bb135e048484048d9c27c4
Route::get('subareas',function(){
    $subareas = Area::whereNotNull('subarea_id')->get();
    dd($subareas);

});

Route::get('profesional_titulo',function(){
    $titulos = Titulo::all();
    $profesionales = Profesional::all();
    $profesional_titulo = Array();
    foreach($profesionales as $profesional){
        $id_prof = $profesional['id'];
        foreach($titulos as $titulo){
            $prof_id = $titulo['profesional_id'];
            if($id_prof == $prof_id){
                array_push($profesional_titulo,array(
                    'profesional' => $profesional,
                    'titulo' => $titulo
                ));
            }
        }
    }
    dd($profesional_titulo);
});

Route::get('profesionales',function(){
    $profesionales = Profesional::all();
    dd($profesionales);
});

Route::get('profesional/{id}',function($id){
    $profesional = Profesional::find($id);
    dd($profesional);
});

Route::get('titulos',function(){
    $titulos = Titulo::all();
    dd($titulos);
});

Route::get('titulo/{id}',function($id){
    $titulo = Titulo::find($id);
    dd($titulo);
});

Route::get('profesionalTieneTitulo/{id}',function($id){
    $profesional = Profesional::find($id)->titulos();
    dd($profesional);
});
*/

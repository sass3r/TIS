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

Route::get('/', function () {
    return view('welcome');
});

Route::get('areas',function(){
    $areas = Area::whereNull('subarea_id')->get();
    dd($areas);

});

Route::post('/import-excel', 'ControllerArea@importarCSV');

Route::get('subareas',function(){
    $subareas = Area::whereNotNull('subarea_id')->get();
    dd($subareas);

});

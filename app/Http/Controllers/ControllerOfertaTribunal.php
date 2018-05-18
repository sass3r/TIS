<?php

namespace App\Http\Controllers;
use App\Http\Controllers\ControllerAsignacionTribunal;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ControllerOfertaTribunal extends Controller
{

    public function index( Request $request,$idProy)
    {
        $nombreProy = \DB::table('proyectos')
            ->select('titulo')
            ->where('id',$idProy)->first();

        $idTutor = \DB::table('asigna_tutores')
                        ->select('tutor_id')
                        ->where('proyecto_id',$idProy)->first();

        if($idTutor != null){
            $nombreTutor = \DB::table('tutores')
                                      ->select('nombre','apellido_paterno','apellido_materno')
                                      ->where('id',$idTutor->tutor_id)->first();
        }
        else
        {
            $nombreTutor = (object) array("nombre"=>"undefined","apellido_paterno"=>"undefined","apellido_materno"=>"undefined");
        }
                
            

      $uno = \DB::table('areas_proyectos')
                ->select('area_id')
                ->whereExists(function ($query) use ($idProy){
                  $query->select(\DB::raw(1))
                  ->from('proyectos')
                  ->whereRaw('areas_proyectos.proyecto_id = ' . $idProy);//400 debe ser remplazado con id de la seleccion de proyecto
                });
      //encontramos su area(s) sub-area(s)
      $dos = \DB::table('areas')
                ->select('*')
                ->whereIn('id',$uno);
      //enlazamos todas las aras y subareas relacionadas con el proyecto
      $tres = \DB::table('areas')
                ->select('id')
                ->whereIn('indice', $dos->select('indice'));
      //encontramos los id de los profesionales
      $cuatro =\DB::table('asigna_areas')
                ->select('profesional_id')
                ->whereIn('area_id',$tres->select('id'));
      //obtenemos los profecionales
    //  $sinTutor = $trib->exceptuarTutores();

      $oferta =\DB::table('profesionales')
                ->select('*')
                ->whereIn('id',$cuatro)->limit(10)->get();
      return view('profPropuestos', compact('oferta','uno','nombreProy','nombreTutor','idProy'));

    }



}

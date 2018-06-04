<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\AsignaTribunal;
use App\RenunciaTribunal;
use App\PerfilProyecto;

class ControllerRenunciaTribunal extends Controller
{
  //Muestra todos los proyectos que un profesional ReflectionFunction
  //Ordenados por fehca de creacion de forma descendente
    public function renunciaProyectoProfesional($profesionalId){//resive el id del tribunal o del profesional
        $numeroRenuncias = 0;
        $proyectoId = AsignaTribunal::where('profesional_id',$profesionalId)
                                      ->where('renuncia',true)->get(['proyecto_id'])->toArray();
        //  dd($proyectoId);
        $proyectos = PerfilProyecto::whereIn('id',$proyectoId)->orderBy('created_at', 'desc')->get()->toArray();
        if($proyectos !=[]){
          $numeroRenuncias = count($proyectos);
        }// falta crear la vista
        return view('profesional_renuncia',compact($proyectos,$numeroRenuncias));
    }

    /**
    * Registra la renuncia de un proyecto recibe como parametro el id del profesional y del proyecto
    * como tambien los campos del formulario de renucia
    */
    public function registroRenuncia($profesionalId,$proyectoId,$forRenuncia)
    {
      $asingacionRenuncia = AsignaTribunales::where('profesional_id',$profesionalId)
                                              ->where('proyecto_id',$proyectoId)
                                              ->get()->last();
      $asingacionRenuncia->renuncia = true;
      $asingacionRenuncia->save(); // actualiza el campo renuncia de asigna_tribunales
      //Registar el formulario de renuncia e la base de datos
      $renuncia = new App\RenunciaTribunal;
      $mensaje = Array();
      $renuncia->descripcion = $forRenuncia->descripcion;
      $renuncia->fecha_renuncia = $forRenuncia->fecha;
      $renuncia->asigna_tribunales_id = $asingacionRenuncia->id;
      $renucia->save();
      $menaje = array('mensaje'=>'La renuncia fue registrada');
      return $mensaje;
    }

}

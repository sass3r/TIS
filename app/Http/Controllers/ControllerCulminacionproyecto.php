<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ControllerCulminacionproyecto extends Controller
{
  //Funcion que permite el registro de un proyecto terminado
  private function proyectoTerminado($proyectoTerminado,&$mensaje)
  {
    $proyecto = new Proyecto;
    $proyecto->id = $proyectoTerminado->id;
    $proyecto->fecha_defenza = $proyectoTerminado->fecha_defenza;
    $proyecto->fecha_culminacion = $proyectoTerminado->fecha_culminacion;
    $proyecto->save();
    $mensaje = array('mensaje'=>'registro de proyecto terminado exitoso');
  }
  // Funcion que verifica si el proyecto que quiero registrar como terminado
  //ya fue registrado antes de registrarlo
  public function proyectoTerminado(Request $proyectoId)
  {
    $mensaje = Array();
    $terminado = Proyecto::find($proyectoId);
    if($terinado != null){
      if($terminado->estado == false)
      {
        $this->proyectoTerminado($terminado, &$mensaje);
        $terminado->estado = true;
        $terminado->save();
      }
      else{
        $mensaje = array('mensaje'=>'Ya se registro la cuminacion del proyecto');
      }
    }
    else{
      $mensaje = array('mensaje'=>'El proyecto no existe');
    }
    return $mensaje;
  }
  //por si ne necesita saber que proyectos ya fueron registrados como terminados
  public function terminoProyecto($id){
    //$mensaje = Array('mensaje'=>'El proyecto aun no se registrado como terminado');
    $termino = false;
    $proyecto = PerfilProyecto::find($id);
    if($proyecto != null){
      return true;
      //$mensaje = array('mensaje'=>'El proyecto ya se a registrado como terminado');
      //Por si se quiere un mensaje de si se termino o no
    }
    return termino;
  }

}

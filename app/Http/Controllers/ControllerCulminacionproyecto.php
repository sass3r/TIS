<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\PerfilProyecto;
use DB;
use Log;


class ControllerCulminacionproyecto extends Controller
{
  //Funcion que permite el registro de un proyecto terminado
  // public function proyectoTerminado($proyectoTerminado,&$mensaje)
  // {
  //   $proyecto = new PerfilProyecto;
  //   $proyecto->id = $proyectoTerminado->id;
  //   $proyecto->fecha_defenza = $proyectoTerminado->fecha_defenza;
  //   $proyecto->fecha_culminacion = $proyectoTerminado->fecha_culminacion;
  //   $proyecto->save();
  //   $mensaje = array('titulo'=>'proyecto','mensaje'=>'registro de proyecto terminado exitoso');
  // }
  // Funcion que verifica si el proyecto que quiero registrar como terminado
  //ya fue registrado antes de registrarlo
  public function proyectoTerminado($proyectoId)
  {
    $mensaje = Array();
    $terminado = PerfilProyecto::find($proyectoId);
    dd($terminado);
    if($terminado != null){
      if($terminado->terminado == false)
      {
        $mensaje = array('titulo'=>'proyecto','mensaje'=>'Desea registrar la cuminacion del proyecto');
        // $terminado->terminado = true;
        // $terminado->save();
        //$this->proyectoTerminado($terminado, &$mensaje);
      }
      else{
        $mensaje = array('titulo'=>'proyecto','mensaje'=>'Ya se registro la cuminacion del proyecto');
      }
    }
    else{
      $mensaje = array('titulo'=>'proyecto','mensaje'=>'El proyecto no existe');
    }
    return $mensaje;
  }
  //por si ne necesita saber que proyectos ya fueron registrados como terminados
  // public function terminoProyecto($id){
  //   //$mensaje = Array('mensaje'=>'El proyecto aun no se registrado como terminado');
  //   $termino = false;
  //   $proyecto = PerfilProyecto::find($id);
  //   if($proyecto != null){
  //     return true;
  //     //$mensaje = array('mensaje'=>'El proyecto ya se a registrado como terminado');
  //     //Por si se quiere un mensaje de si se termino o no
  //   }
  //   return termino;
  // }

  public function buscar($terminoBusqueda,$pagina)
  {
      $terminoBusqueda = $this->normaliza($terminoBusqueda);
      $primerTermino = $terminoBusqueda.'%';
      $segundoTermino = '%'.$terminoBusqueda.'%';
      $tercerTermino = '%'.$terminoBusqueda;
      $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
      $proyectosEncontrados = PerfilProyecto::where('terminado',false)// exceptua proyecto terminado
      ->where(function($consulta) use ($terminosClave) {
          foreach($terminosClave as $terminoClave)
          {
              $consulta->orWhere('indice','like',$terminoClave);
          }
      });
      Paginator::currentPageResolver(function() use ($pagina){
              return $pagina;

      });
      $proyectosPaginados = $proyectosEncontrados->paginate(15);
      return Response::json($proyectosPaginados,200);
  }

   public function normaliza($cadena){
      $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
      $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
      $cadena = utf8_decode($cadena);
      $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
      $cadena = strtolower($cadena);
      return utf8_encode($cadena);
  }
}

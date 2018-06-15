<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Pagination\Paginator;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\PerfilProyecto;
use App\ProyectoTerminado;
use App\AsignaTribunal;
use App\RenunciaTribunal;
use App\Profesional;
use App\ProyectoEstudiante;
use App\Estudiante;
use App\ProyectoTutor;
use App\Tutor;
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
  /*****************************************************/
  // Funcion que verifica si el proyecto que quiero registrar como terminado
  //ya fue registrado antes de registrarlo
  public function proyectoTerminado(Request $peticion)
  {
    $mensaje = Array();
    $proyectoId = $peticion->idProyecto;
    $terminado = PerfilProyecto::find($proyectoId);
    if($terminado != null){
      if($terminado->terminado == false)
      {
        $mensaje = array('titulo'=>'Correcto','mensaje'=>'Se registro la culminacion del proyecto');
        $terminado->terminado = true;
        $terminado->save();
        $fecha = $peticion->fechaDefensa;
        $fechaRegistro = date("D M d, Y G:i");
        $proyTerminado = new ProyectoTerminado;
        $proyTerminado->fecha_defenza = $fecha;
        $proyTerminado->fecha_culminacion = $fechaRegistro;
        $proyTerminado->proyecto_id = $proyectoId;
        $proyTerminado->save();
      }
      else{
        $mensaje = array('titulo'=>'Error','mensaje'=>'Ya se registro la cuminacion del proyecto');
      }
    }
    else{
      $mensaje = array('titulo'=>'Error','mensaje'=>'El proyecto no existe');
    }
    return Response::json($mensaje,200);
  }
  //por si ne necesita saber que proyectos ya fueron registrados como terminados
  /*public function terminoProyecto(Request $peticion){
      $fecha = $peticion->fechaDefensa;
      $fechaRegistro = date("D M d, Y G:i");
      $terminado = new ProyectoTerminado;
      $terminado->fecha_defenza = fecha;
      $terminado->fecha_culminacion = $fechaRegistro;
      $terminado->save();
  }*/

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

/* posibles funciones para los detalles del proyecto */
  public function proyecto($idProyecto){
    $respuesta = Array();
    $tribunal = $this->proyectoTribunal($idProyecto);
    $estudiante = $this->proyectoEstudiante($idProyecto);
    $tutor = $this->proyectoTutor($idProyecto);
    $proyecto = PerfilProyecto::where('id',$idProyecto)->get()->toArray();
    $respuesta = array('tribunales'=>$tribunal,'estudiantes'=>$estudiante,'tutores'=>$tutor,'proyecto'=>$proyecto);
    return Response::json($respuesta,200);
  }

  public function proyectoTribunal($idProyecto){
      $tribunalId = AsignaTribunal::where('proyecto_id',$idProyecto)->get(['profesional_id'])->toArray();
      //$tribunal1 = AsignaTribunal::where('proyecto_id',$idProyecto)->get(['renuncia'])->toArray();
      $tribunal = Profesional::whereIn('id',$tribunalId)->get()->toArray();
      return $tribunal;
  }

  public function proyectoEstudiante($idProyecto){
       $estudianteId = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get(['estudiante_id'])->toArray();
       $estudiante = Estudiante::whereIn('id',$estudianteId)->get()->toArray();
       return $estudiante;
  }

  public function proyectoTutor($idProyecto){
    $tutorId = ProyectoTutor::where('proyecto_id',$idProyecto)->get(['tutor_id'])->toArray();
    $tutor = Tutor::whereIn('id',$tutorId)->get()->toArray();
    return $tutor;
  }

   public function normaliza($cadena){
      $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
      $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
      $cadena = utf8_decode($cadena);
      $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
      $cadena = strtolower($cadena);
      return utf8_encode($cadena);
   }

    public function buscarProyectos($terminoBusqueda,$pagina)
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
        $proyectosValidos = collect();
        $proyectos = $proyectosEncontrados->get();
        foreach ($proyectos as $proyecto)
        {
            $idProyecto = $proyecto->id;
            $tutores = ProyectoTutor::where('proyecto_id',$idProyecto)->get()->toArray();
            $estudiantes = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get()->toArray();
            $tribunales = AsignaTribunal::where('proyecto_id',$idProyecto)->where('renuncia',false)->get()->toArray();
            if($tutores != [] && $estudiantes != [] && count($tribunales)>=3)
            {
                $proyectosValidos->push($proyecto); 
            } 
        }
        $tamResultados = $proyectosValidos->count();
        $resPorPagina = 15;
        $proyectosPaginados = $proyectosValidos->forPage($pagina,$resPorPagina);
        $resultados = array("numeroResultados"=>$resPorPagina,"totalResultados"=>$tamResultados,"proyectos"=>$proyectosPaginados);
        return Response::json($resultados,200);
    }

  public function obtenerProyectosPendientes(){
      $proyectos = PerfilProyecto::select('id')->where('terminado',false)->get()->toArray();
      $proyectosCollect = collect();
      foreach ($proyectos as $proyecto){
          $filtro = $this->verificarRestricciones($proyecto);
          if($filtro){
              $proyectosCollect->push($proyecto);
          }
      }
      return Response::json($proyectosCollect,200);
  }

  public function verificarRestricciones($idProyecto){
        $respuesta = false;
        $tutores = ProyectoTutor::where('proyecto_id',$idProyecto)->get()->toArray();
        $estudiantes = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get()->toArray();
        $tribunales = AsignaTribunal::where('proyecto_id',$idProyecto)->where('renuncia',false)->get()->toArray();
        if($tutores != [] && $estudiantes != [] && count($tribunales)<3 && count($tribunales)>=1)
        {
            $respuesta = true;
        }
        return $respuesta;  
  }

}

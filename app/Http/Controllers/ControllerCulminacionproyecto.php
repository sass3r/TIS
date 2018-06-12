<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\PerfilProyecto;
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
    $proyectoId = $peticion->id;
    $terminado = PerfilProyecto::find($proyectoId);
    if($terminado != null){
      if($terminado->terminado == false)
      {
        $mensaje = array('titulo'=>'proyecto','mensaje'=>'Desea registrar la cuminacion del proyecto');
        $terminado->terminado = true;
        $terminado->save();
        $this->terminoProyecto($peticion);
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
  public function terminoProyecto(Request $peticion){
      $fecha = $peticion->fecha;
      $fechaRegistro = getDate();
      $terminado = new ProyetoTerminado;
      $terminado->fecha_renuncia= fecha;
      $terminado->fecha_culminacion = $fechaRegistro;
      $terminado->save();
  }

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

/* posibles funciones para los detalles del proyecto 
  public function proyecto(Request $peticion){
    $respuesta = Array();
    $idProfesional = $peticion->idProf;
    $idProyecto = $peticion->idProyecto;
    $tribunal = $this->proyectoTribunal($idProyecto);
    $estudiante = $this->proyectoEstudiante($idProyecto);
    $tutor = $this->proyectoTutor($idProyecto);
    $proyecto = PerfilProyecto:: where('id',$idProyecto)->get()->toArray();
    $respuesta = array('tribunal'=>$tribunal,'estudiante'=>$estudiante,'tutor'=>$tutor,'proyecto'=>$proyecto);
    return $respuesta;
  }

  public function proyectoTribunal($idProyecto){
      $tribunalId = AsignaTribunal::where('proyecto_id',$idProyecto)->get(['profesional_id'])->toArray();
      //$tribunal1 = AsignaTribunal::where('proyecto_id',$idProyecto)->get(['renuncia'])->toArray();
      $tribunal = Profesional::whereIn('id',$tribunalId)->get(['indice'])->toArray();
      return $tribunal;
  }
  public function proyectoEstudiante($idProyecto){
       $estudianteId = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get(['estudiante_id'])-> toArray();
       $estudiante = Estudiante:: whereIn('id',$estudianteId)->get()->toArray();
       return $estudiante;
  }

  public function proyectoTutor($idProyecto){
    $tutorId = ProyectoTutor::where('proyecto_id',$idProyecto)->get(['tutor_id'])->toArray();
    $tutor = Tutor:: whereIn('id',$tutorId)->get()->toArray();
    return $tutor;
  }
*/
   public function normaliza($cadena){
      $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
      $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
      $cadena = utf8_decode($cadena);
      $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
      $cadena = strtolower($cadena);
      return utf8_encode($cadena);
  }
}

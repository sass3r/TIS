<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Response;
// use Illuminate\Http\JsonResponse;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\AsignaTribunal;
use App\RenunciaTribunal;
use App\PerfilProyecto;
use App\Profesional;
use App\ProyectoEstudiante;
use App\Estudiante;
use App\ProyectoTutor;
use App\Tutor;
use DB;

class ControllerRenunciaTribunal extends Controller
{
  // public function buscarProfesional($terminoBusqueda)
  // {
  //     $terminoBusqueda = $this->normaliza($terminoBusqueda);
  //     $primerTermino = $terminoBusqueda.'%';
  //     $segundoTermino = '%'.$terminoBusqueda.'%';
  //     $tercerTermino = '%'.$terminoBusqueda;
  //     $terminosClave = [$primerTermino,$tercerTermino];
  //     $profesionalesEncontrados = Profesional::where(function($consulta) use ($terminosClave) {
  //         foreach($terminosClave as $terminoClave)
  //         {
  //             $consulta->orWhere('indice','like',$terminoClave);
  //         }
  //     });
  //     $profesionalesPaginados = $profesionalesEncontrados->paginate(10)->first();
  //     $idProfesional = $profesionalesPaginados->id;
  //     $proyectos = $this->renunciaProyectoProfesional($idProfesional);
  //     return Response::json($proyectos,200);
  // }
  //Muestra todos los proyectos que un profesional ReflectionFunction
  //Ordenados por fehca de creacion de forma descendente
    public function buscarProfesional($nombreProfesional){
        $proyectos = Array();
        $proyecto = array("titulo"=>"profesinal","mensaje"=> "Ningun profesional habilitado coincide con esta busquesda");
        $nombreProfesional = $this->normaliza($nombreProfesional);
        $profesional = Profesional::where('indice',$nombreProfesional,'estado',true)->get()->last();
        if($profesional != null){
          $idProfesional = $profesional->id;
          $proyectosProfesional = $this->renunciaProyectoProfesional($idProfesional);
          $proyectos = $proyectosProfesional;
        }
        return Response::json($proyectos,200);//->paginate(10);
    }

    private function renunciaProyectoProfesional($profesionalId){//resive el id del tribunal o del profesional
        $proyectoId = AsignaTribunal::where('profesional_id',$profesionalId)
                                      ->where('renuncia',true)->get(['proyecto_id'])->toArray();
        //  dd($proyectoId);
        $proyectos = PerfilProyecto::whereIn('id',$proyectoId)->orderBy('created_at', 'desc')->get();
        return $proyectos;
        //return view('profesional_renuncia',compact($proyectos,$numeroRenuncias));
    }

    public function renuncia($Request $peticion){
      $respuesta = Array();
      //$mensaje = array("titulo"->"Renuncia profesional a proyecto", "mensaje" =>"Ningun profesional habilitado coinside con esta busqueda");
      $idProfesional = $peticion->idProf;
      $idProyecto = $peticion->idProyecto;
      $tribunal = $this->proyectoTribunal($idProyecto);
      $estudiante = $this->proyectoEstudiante($idProyecto);
      $tutor = $this->proyectoTutor($idProyecto);
      $proyecto = PerfilProyecto:: where('id',$idProyecto)->get()->toArray();
      $respuesta = array('tribunal'=>$tribunal,'estudiante'=>$estudiante,'tutor'=>$tutor,'proyecto'=>$proyecto);
      return $respuesta;
      //return $mensaje;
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
  //  public function verificaProyecto()

    /**
    * Registra la renuncia de un proyecto recibe como parametro el id del profesional y del proyecto
    * como tambien los campos del formulario de renucia
    */
    // public function registroRenuncia($profesionalId,$proyectoId,$forRenuncia)
    // {
    //   $asingacionRenuncia = AsignaTribunales::where('profesional_id',$profesionalId)
    //                                           ->where('proyecto_id',$proyectoId)
    //                                           ->get()->last();
    //   $asingacionRenuncia->renuncia = true;
    //   $asingacionRenuncia->save(); // actualiza el campo renuncia de asigna_tribunales
    //   //Registar el formulario de renuncia e la base de datos
    //   $renuncia = new App\RenunciaTribunal;
    //   $mensaje = Array();
    //   $renuncia->descripcion = $forRenuncia->descripcion;
    //   $renuncia->fecha_renuncia = $forRenuncia->fecha;
    //   $renuncia->asigna_tribunales_id = $asingacionRenuncia->id;
    //   $renucia->save();
    //   $menaje = array('mensaje'=>'La renuncia fue registrada');
    //   return $mensaje;
    // }

      public function normaliza($cadena)
      {
          $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
          $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
          $cadena = utf8_decode($cadena);
          $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
          $cadena = strtolower($cadena);
          return utf8_encode($cadena);
      }
}

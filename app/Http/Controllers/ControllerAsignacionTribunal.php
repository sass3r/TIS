<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
// use App\Http\Controllers\ExceptuarTutor;
// use App\Http\Controllers\ControllerRenunciaTribunal;

use App\Profesional;
use App\AsignaTutor;
use App\AsignaTribunal;
use App\Area;
use App\PerfilProyecto;
use App\ProyectoTutor;
use App\ExceptuarTutor;
use App\AsignaTrinunal;

use DB;
use Log;
class ControllerAsignacionTribunal extends Controller
{
    public function crear(Request $proyecto){
        $mensaje = Array();
		$proyectoId = $proyecto->proyecto_id;
        $profId = $proyecto->profesional_id;
        Log::info("registrando asignacion " .$proyectoId . " " . $profId);
        $existe = $this->existeAsignacion($proyectoId,$profId,$mensaje);
        if($existe == null){
          if($this->verificarNumeroTribunales($proyectoId)){
              Log::info("registrando asignacion " .$proyectoId . " " . $profId);
              $asignaTribual = new AsignaTribunal;
              $asignaTribual->proyecto_id = $proyecto->proyecto_id;
              $asignaTribual->profesional_id = $proyecto->profesional_id;
              $asignaTribual->renuncia = false;
              $asignaTribual->save();
              $mensaje = array('titulo'=>'Correcto','mensaje'=>"Asignacion de tribunal registrada");
          }
          else
          {
            $mensaje = array('titulo'=>'Error','mensaje'=>"El proyecto ya cuenta con 4 tribunales asignados");
          }
        }
        else
        {
          $mensaje = array('titulo'=>'Error','mensaje'=>"El tribunal ya esta asignado");
        }
        return Response::json($mensaje);
    }
    private function existeAsignacion($proyecto_id,$profId,&$mensaje){
        $proyecto = AsignaTribunal::where('proyecto_id',$proyecto_id)->where('profesional_id',$profId)->first();
        return $proyecto;
    }

    private function verificarNumeroTribunales($proyectoId){
        $numeroTribunales = AsignaTribunal::where('proyecto_id',$proyectoId)->get()->count();
        return ($numeroTribunales <= 3);
    }

    public function existeProyecto($proyecto)
    {
        $mensaje = Array();
        $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get()->last();
        if($id_proyecto == NULL)
        {
          $mensaje = array('titulo'=>$proyecto,'mensaje'=>"no se encuentra registrado");
        }
        $id_proyecto = PerfilProyecto::where('id',$proyecto)->get()->last();
        if($id_proyecto == NULL)
        {
          $mensaje = array('titulo'=>$proyecto,'mensaje'=>"no se encuentra registrado");
        }
        return $mensaje;
    }

    public function idProyecto(Request $proyecto)
    {
      $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get();
      return $id_proyecto;
      //$id = (int)$id_proyecto['0']->id;
      //$this->exceptuarTutores($id);
    }
// function terminada se necesita el titulo del proyecto
    public function exceptuarTutores($tituloProyecto)
    {
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      if($idExceptionTutor != []){
        $profesional = Profesional::where('id','<>',$idExceptionTutor)->get();
      }
      else{
          $profesional = Profesional::all();
      }
      return $profesional;
    }

// Resive el nombre del proyecto
    public function renunciaTribunal($tituloProyecto){
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      $idProfeionalRenuncia = AsignaTribunal::where('proyecto_id',$idproyecto)->where('renuncia',true)->get(['profesional_id'])->toArray();
      if($idExceptionTutor != []){
        $profesional = Profesional::where('id','<>',$idExceptionTutor)
                                  ->where('id','<>',$idProfeionalRenuncia)->get()->toArray();
      }
      else{
          $profesional = Profesional::where('id','<>',$idProfeionalRenuncia)->get()->toArray();
      }
      return $profesional;
    }
    //Revise el id dl profesional nos muestra su carga horaria y sus proyectos
    public function cargaHoraria($profesionalId){
       $cantidadProyectos = 0;
       $proyectoAsignado = AsignaTribunal::where('profesional_id',$profesionalId)
                                          ->where('renuncia',false)->get(['proyecto_id'])->toArray();

       if($proyectoAsignado != []){
        //  dd($proyectoAsignado);
         $proyectos = PerfilProyecto::whereIn('id',$proyectoAsignado)
                                    ->where('estado',false)->get()->toArray();
         $cantidadProyectos = count($proyectos);
        //  dd($cantidadProyectos);
        //  dd($proyectos);
       }
       return view('tribunalAsuCargo',,compact($proyectoAsignado,$cantidadProyectos));
    }
  }

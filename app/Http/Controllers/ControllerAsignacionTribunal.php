<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
// use App\Http\Controllers\ExceptuarTutor;
// use App\Http\Controllers\ExceptuarTutor;
// use App\Http\Controllers\ControllerRenunciaTribunal;

use App\Profesional;
use App\AsignaTutor;
use App\AsignaTribunal;
use App\Area;
use App\PerfilProyecto;
use App\ProyectoTutor;
use App\ExceptuarTutor;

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
// jhonas llama a esta funcion esto esta funcionando
    public function exceptuarTutores($id_proyecto)
    {
      $id_tutor = ProyectoTutor::where('proyecto_id',$id_proyecto)->get()->last();
      // dd($id_tutor);
      $id_tutor = $id_tutor->tutor_id;
      $id_exception_tutor = ExceptuarTutor::where('tutor_id',$id_tutor)->get()->last();
      $id_exception_tutor = $id_exception_tutor->profesional_id;

      $id_exceptuar_docente_renuncia = $this->asignaTribunalRenuncia($id_proyecto)->all();
      // dd($id_exceptuar_docente_renuncia);

      if($id_exceptuar_docente_renuncia != []){
        // dd("Proceso complicado");
        $id_profesional_renuncia = $id_exceptuar_docente_renuncia ;
        // dd($id_profesional_renuncia);
        $profesional = Profesional::where('id','<>',$id_exception_tutor)->get();
        // $profesional = Profesional::where('id','<>',$id_exception_tutor)
        //                           ->whereIn('id','<>',$id_exceptuar_docente_renuncia)
        //                           ->get();
        // dd($profesional);
      }
      else{
          $profesional = Profesional::where('id','<>',$id_exception_tutor)->get();

      }
      // dd($id_exception_tutor);
      // $exeptuarTutor = ExceptuarTutor::()
      // $profesional = Profesional::where('id','<>',$id_exception_tutor)->get();
      // dd($profesional);
      return $profesional;
    }

    public function asignaTribunalRenuncia($proyecto_id){
      $renuncia = AsignaTribunal::where('proyecto_id',$proyecto_id)
                                  ->where('renuncia',false)
                                  ->get();
      return $renuncia;
    }
    // public function asignaTribunalRenuncia($proyecto_id)
    // {
    //     $renuncia = \DB::('asigna_tribunales')
    //     ->join('renuncia_tribunales','renuncia_tribunales.id_asigna_tribunal','=','asigna_tritubales.id')
    //     ->where('asigna_tribunal.proyecto_id',$tribunal_id)
    //     ->where('renuncia_tribunales','<>','true');
    //     ->select('asigna_tribunales.profesional_id',)->get();
    //     return $renuncia;
    // }
  }

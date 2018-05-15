<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Http\Controllers\Controller;
// use App\Http\Controllers\ExceptuarTutor;
// use App\Http\Controllers\ExceptuarTutor;
// use App\Http\Controllers\ControllerRenunciaTribunal;

use App\Profesional;
use App\AsignaTutor;
use App\Area;
use App\PerfilProyecto;
use App\ProyectoTutor;
use App\ExceptuarTutor;

use DB;
use Log;
class ControllerAsignacionTribunal extends Controller
{

    public function existeProyecto(Request $proyecto)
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
      // dd($id_exception_tutor);
      // $exeptuarTutor = ExceptuarTutor::()
      $profesional = Profesional::where('id','<>',$id_exception_tutor)->get();
      // dd($profesional);
      return $profesional;
    }
  }

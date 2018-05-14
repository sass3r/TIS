<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\AsignaTutor;
use App\Area;
use App\PerfilProyecto;
use App\ProyectoTutor;

use App\Http\Controllers\ControllerRenunciaTribunal;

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
      $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get()->last();
      $id = $id_proyecto->id;
      $this->exceptuarTutores($id);
    }

    public function exceptuarTutores($id_proyecto)
    {
      $id_tutor = ProyectoTutor::where('id_proyecto',$id_proyecto)->get()->last();
      $id_tutor = $id_tutor->id;
      $id_exception_tutor = ExceptuarTutor::where('tutor_id',$id_tutor)->get()->last();
      $id_exception_tutor = $id_exception_tutor->profesional_id;
      $profesional = Profesional::where('id','<>',$id_exception_tutor)->get()->last();
      // dd($profesional);
      return $profesional;
    }
  }

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\AsignaTutor;
use App\Area;
class ControllerAsignacionTribunal extends Controller
{
    public function index()
    {
        //
    }
    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {

    }
    public function exceptuarTutores()
    {
      $exceptuarTutor = Array();
      $asigna = AsignaTutor::all();
      foreach ($asigna as $tutor)
      {
          $profesional = Profesional::find($tutor->profesional_id);
          if($profesional == NULL)
          {
                $exceptuarTutor = array('nombre'=>$profesional->nombre,
                                  'apellido_paterno'=>$profesional->apellido_paterno,
                                  'apellido_materno'=>$profesional->apellido_materno,
                );
          }
      }
      return $exceptuarTutor;
    }
    public function existeProyecto(Requests $proyecto){
        $mensaje = Array;
        $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get()->last();
        if($id_proyecto == NULL){
          $mensaje = array('titulo'=>$proyecto,'mensaje'=>"no se encuentra registrado");
        }
        $id_proyecto = PerfilProyecto::where('id',$proyecto)->get()->last();
        if($id_proyecto == NULL){
          $mensaje = array('titulo'=>$proyecto,'mensaje'=>"no se encuentra registrado");
        }
        return $mensaje;
    }

    public function idProyecto(Requests $proyecto){
      $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get()->last();
      $id = $id_proyecto->id;
      $this->exceptuarTutores($id);
    }
    public function exceptuarTutores($id_proyecto){
      $id_tutor = ProyectoTutor::where('id_proyecto',$id_proyecto)->get()->last();
      $id_tutor = $id_tutor->id_tutor>;
      $id_exception_tutor = ExceptuarTutor::where('tutor_id',$id_tutor)->get()->last();
      $id_exception_tutor = $id_exception_tutor->profesional_id;
      $profesional = Profesional::where('id','<>',$id_exception_tutor)->get();
      return $profesional;
    }
  }

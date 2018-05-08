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
<<<<<<< HEAD

=======
>>>>>>> 4806bebb2c42580b2def05d9e65e1a9e60e1c253
}

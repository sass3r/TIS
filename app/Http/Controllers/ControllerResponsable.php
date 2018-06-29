<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Responsable;

class ControllerResponsable extends Controller
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function registrarResponsable(Request $request)
    {
        $nombreCompleto = $request->nombreCompleto;
        $correo = $request->correo;
        $mensaje = Array();
        if(!$this->existeResponsable($nombreCompleto,$correo))
        {
            $responsable = new Responsable;
            $responsable->nombre_completo = $nombreCompleto;
            $responsable->correo = $correo;
            $responsable->save();
            $mensaje = array("titulo"=>"Correcto","mensaje"=>"El responsable fue registrado");
        }
        else
        {
            $mensaje = array("titulo"=>"Error","mensaje"=>"El responsable ya fue registrado anteriormente"); 
        }
        return Response::json($mensaje,200);
    }

    /**
     * @param $nombreCompleto
     * @param $correo
     * @return bool
     */
    public function existeResponsable($nombreCompleto, $correo)
    {
        $existe = Responsable::where('nombre_completo',$nombreCompleto)->where('correo',$correo)->get()->first();
        return ($existe != null);
    }
}

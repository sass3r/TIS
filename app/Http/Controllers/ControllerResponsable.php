<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use App\Responsable;

class ControllerResponsable extends Controller
{
    /**
     * Registra un nuevo responsable en la base de datos
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Support\Facades\Response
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
     * Verifica si el responsable no existe en la base de datos
     * 
     * @param  String,String
     * @return Boolean
     */
    public function existeResponsable($nombreCompleto,$correo)
    {
        $existe = Responsable::where('nombre_completo',$nombreCompleto)->where('correo',$correo)->get()->first();
        return ($existe != null);
    }
}

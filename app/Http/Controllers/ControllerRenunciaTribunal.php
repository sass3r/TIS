<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ControllerRenunciaTribunal extends Controller
{

    public function renuncia($asignaTribunalId){
        $respuesta = false;
        $renuncia = RenunciaTribunal::where('asigna_tribunales_id',$asignaTribunalId)->get()->last();
        if($renuncia->renuncia == true){
            $respuesta = true;
        }
        return $respuesta;
    }

    public function renuncia($avandono)
    {
      //$avandono tiene que descripcion fecha de la renuncia y renuncia
      $renuncia = new App\RenunciaTribunal;
      $mensaje = Array;
      $renuncia->descripcion = $avandono->descripcion;
      $renuncia->fecha_renuncia = getdate();
      $renuncia->renuncia = true;
      $renucia->save();
      $menaje = array('mensaje'='La renuncia fue registrada');
      return $mensaje;
    }

}

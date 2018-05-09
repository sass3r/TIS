<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\AsignaArea;
use Illuminate\Support\Facades\Response;
use Log;
use PDOException;

class ControllerAsignaArea extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $mensaje = Array();
        $exception = false;
        $asignaArea = new AsignaArea;
        $profesional_id = $request->profesional_id;
        $area_id = $request->area_id;
        Log::info('Registrando asignacion profesional: ' . $profesional_id . ' area:' . $area_id);
        if(!$this->asignacionRepetida($profesional_id,$area_id))
        {
            $asignaArea->profesional_id = $profesional_id;
            $asignaArea->area_id = $area_id;
            try{
                $asignaArea->save();
            }
            catch(\PDOException $e){
                Log::info("Exception catched: " .$e->getMessage());
                $exception = true;
                $mensaje = array("titulo"=>"Error","mensaje" => "Error en la consulta a la base de datos");     
            }
            if(!$exception)
                $mensaje = array("titulo"=>"Correcto","mensaje" => "Asignacion de area registrada satisfactoriamente");
        }
        else
        {
            $mensaje = array("titulo"=>"Error","mensaje" => "La area especificada ya se encuentra asignada");     
        
        }
        return Response::json($mensaje);
    }

    public function asignacionRepetida($profesional_id,$area_id)
    {
        $respuesta = false;
        $profesional = AsignaArea::where('profesional_id',$profesional_id);
        $areaRepetida = $profesional->where('area_id',$area_id)->first();
        if($areaRepetida != null)
            $respuesta = true;
        return $respuesta;
    }

}

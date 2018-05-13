<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Titulo;
use Log;

class ControllerTitulo extends Controller
{
    public function procesarDatosExcel($hojaExcel,&$mensaje)
    {
        Log::info("Iniciando importacion de titulos");
        foreach($hojaExcel as $fila)
        {
            $codigo = $fila->codigo;
            $nombre = $fila->nombre;
            if(!$this->existeTitulo($codigo))
            {
                $titulo = new Titulo;
                $titulo->id = $codigo;
                $titulo->nombre = $nombre;
                $titulo->save(); 
            } 
        }
    
    }

    public function existeTitulo($codigo)
    {
        $respuesta = false;
        $titulo = Titulo::where('id',$codigo)->first();
        if($titulo != null)
            $respuesta = true;
        return $respuesta; 
    }
}

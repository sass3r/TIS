<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Titulo;

class ControllerTitulo extends Controller
{
    /**
     * @param $hojaExcel
     * @param $mensaje
     */
    public function procesarDatosExcel($hojaExcel, &$mensaje)
    {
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

    /**
     * @param $codigo
     * @return bool
     */
    public function existeTitulo($codigo)
    {
        $respuesta = false;
        $titulo = Titulo::where('id',$codigo)->first();
        if($titulo != null)
            $respuesta = true;
        return $respuesta; 
    }
}

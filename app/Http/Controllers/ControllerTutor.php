<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Tutor;

class ControllerTutor extends Controller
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
            $apellidoPaterno = $fila->ape_pat;
            $apellidoMaterno = $fila->ape_mat;
            $codigoTitulo = $fila->cod_tit;
            $nombreNormal = normaliza($nombre);
            $apellidoPatNormal = normaliza($apellidoPaterno);
            $apellidoMatNormal = normaliza($apellidoMaterno);
            $indice = $nombreNormal . " " . $apellidoPatNormal . " " . $apellidoMatNormal;
            if(!$this->existeTutor($codigo))
            {
                $tutor = new Tutor;
                $tutor->id = $codigo;
                $tutor->nombre = $nombre;
                $tutor->apellido_paterno = $apellidoPaterno;
                $tutor->apellido_materno = $apellidoMaterno;
                $tutor->indice = $indice;
                $tutor->titulo_id = $codigoTitulo;
                $tutor->save(); 
            } 
        }
    }

    /**
     * @param $codigo
     * @return bool
     */
    public function existeTutor($codigo)
    {
        $respuesta = false;
        $tutor = Tutor::where('id',$codigo)->first();
        if($tutor != null)
            $respuesta = true;
        return $respuesta; 
    }
}


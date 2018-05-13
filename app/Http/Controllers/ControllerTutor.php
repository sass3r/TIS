<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Tutor;
use Log;

class ControllerTutor extends Controller
{
    public function procesarDatosExcel($hojaExcel,&$mensaje)
    {
        Log::info("Iniciando importacion de tutores");
        foreach($hojaExcel as $fila)
        {
            $codigo = $fila->codigo;
            $nombre = $fila->nombre;
            $apellidoPaterno = $fila->ape_pat;
            $apellidoMaterno = $fila->ape_mat;
            $codigoTitulo = $fila->cod_tit;
            $nombreNormal = $this->normaliza($nombre);
            $apellidoPatNormal = $this->normaliza($apellidoPaterno);
            $apellidoMatNormal = $this->normaliza($apellidoMaterno);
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

    public function existeTutor($codigo)
    {
        $respuesta = false;
        $tutor = Tutor::where('id',$codigo)->first();
        if($tutor != null)
            $respuesta = true;
        return $respuesta; 
    }

    public function normaliza ($cadena){
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
}


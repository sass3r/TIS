<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\Tutor;
use App\ExceptuarTutor;
use Log;

class ControllerExceptuarTutor extends Controller
{
    public function relacionarProfesionalTutor()
    {
       $profesionales = Profesional::all();
       $tutores = Tutor::all();
       foreach($tutores as $tutor)
       {
         Log::info("Tutor: " . $tutor->nombre . $tutor->apellido_paterno . $tutor->apellido_materno);
         $nombre = trim($tutor->nombre);
         $nombre = $this->normaliza($nombre);
         $nombres = $this->splitCadena($nombre);
         $tutorPrimerNombre = $nombres[0];
         $tutorSegundoNombre = "";
         if(count($nombres)>1)
         {
           $tutorSegundoNombre = $nombres[1];
         }
         $apellidoPaterno = trim($tutor->apellido_paterno);
         $apellidoPaterno = $this->normaliza($apellidoPaterno);
         $apellidoPaterno = $this->quitarEspacioPunto($apellidoPaterno);

         $apellidoMaterno = trim($tutor->apellido_materno);
         $apellidoMaterno = $this->normaliza($apellidoMaterno);
         $apellidoMaterno = $this->quitarEspacioPunto($apellidoMaterno);

         //$profesionalesEncontrados = Profesional::where('indice','like',$primerNombre.'%')->where('indice','like','%'.$apellidoPaterno.'%')->get();
         $profesionalesEncontrados = Profesional::where('indice','like','%'. $apellidoPaterno . ' ' . $apellidoMaterno)->orWhere('indice','like','%'. $apellidoPaterno . ' ' . $apellidoMaterno .'%')->get();
         Log::info("Profesionales encontrados " . count($profesionalesEncontrados));
         foreach($profesionalesEncontrados as $encontrado)
         {
           Log::info("Profesional: " . $encontrado->nombre . $encontrado->apellido_paterno . $encontrado->apellido_materno);
           $profNombre = trim($encontrado->nombre);
           $profNombres = $this->splitCadena($profNombre);
           $profPrimerNombre = $profNombres[0];
           $profSegundoNombre = "";
           if(count($profNombres)>1)
           {
             $profSegundoNombre = $profNombres[1];
           }
           if
         }
       }

    }

    public function splitCadena($cadena)
    {
      $nombres = explode(" ",$cadena);
      //dd($nombres);
      Log::info('Tamanio nombres' . count($nombres));
      $primerNombre = $nombres[0];
      $primerNombre = $this->quitarEspacioPunto($primerNombre);
      $nombres[0] = $primerNombre;
      if(count($nombres)>1)
      {
        $segundoNombre = $nombres[1];
        $segundoNombre = $this->quitarEspacioPunto($segundoNombre);
        $nombres[1] = $segundoNombre;
      }
      return $nombres;
    }

    public function quitarEspacioPunto($cadena)
    {
      $cadena = trim($cadena);
      $longitudCadena = strlen($cadena);
      if($this->char_at($cadena,($longitudCadena-1)) == '.')
      {
        $cadena = substr($cadena,0,$longitudCadena-2);
      }
      return $cadena;
    }

    public function char_at($cadena,$pos)
    {
      if(strlen($cadena)>0)
        return $cadena{$pos};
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

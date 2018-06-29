<?php
/**
 * Created by PhpStorm.
 * User: FAMILY
 * Date: 28/6/2018
 * Time: 19:26
 */

namespace App\Servicios;
use App\Profesional;
use App\Tutor;
use App\ExceptuarTutor;
use Log;

class ServicioExceptuarTutor
{
    public function relacionarProfesionalTutor()
    {
        $profesionales = Profesional::all();
        $tutores = Tutor::all();
        foreach($tutores as $tutor)
        {
            Log::info("Tutor: " . $tutor->nombre . $tutor->apellido_paterno . $tutor->apellido_materno);
            $nombre = trim($tutor->nombre);
            $nombre = normaliza($nombre);
            $nombres = $this->splitCadena($nombre);
            $tutorPrimerNombre = $nombres[0];
            $tutorSegundoNombre = "";
            $numeroNomTutor = count($nombres);
            if($numeroNomTutor>1)
                $tutorSegundoNombre = $nombres[1];
            $apellidoPaterno = trim($tutor->apellido_paterno);
            $apellidoPaterno = normaliza($apellidoPaterno);
            $apellidoPaterno = $this->quitarEspacioPunto($apellidoPaterno);

            $apellidoMaterno = trim($tutor->apellido_materno);
            $apellidoMaterno = normaliza($apellidoMaterno);
            $apellidoMaterno = $this->quitarEspacioPunto($apellidoMaterno);
            $profEncontrado = false;
            $profesionalEncontrado = null;
            $contador = 0;

            //$profesionalesEncontrados = Profesional::where('indice','like',$primerNombre.'%')->where('indice','like','%'.$apellidoPaterno.'%')->get();
            $profesionalesEncontrados = Profesional::where('indice','like','%'. $apellidoPaterno . ' ' . $apellidoMaterno)->orWhere('indice','like','%'. $apellidoPaterno . ' ' . $apellidoMaterno .'%')->get();
            $numeroProfesionalesEncontrados = count($profesionalesEncontrados);
            Log::info("Profesionales encontrados " . $numeroProfesionalesEncontrados);
            while(!$profEncontrado && $contador < $numeroProfesionalesEncontrados)
            {
                $encontrado = $profesionalesEncontrados[$contador];
                Log::info("Profesional: " . $encontrado->nombre . $encontrado->apellido_paterno . $encontrado->apellido_materno);
                $profNombre = trim($encontrado->nombre);
                $profNombre = normaliza($profNombre);
                $profNombres = $this->splitCadena($profNombre);
                $profPrimerNombre = $profNombres[0];
                $profSegundoNombre = "";
                $numeroNomProf = count($profNombres);
                if($numeroNomProf>1)
                    $profSegundoNombre = $profNombres[1];
                //$profesionalEncontrado = $encontrado;
                if(count($profesionalesEncontrados)!=0)
                {
                    if($numeroNomTutor == $numeroNomProf)
                    {
                        if($numeroNomTutor == 2)
                        {
                            $longitudSegundoNomTutor = strlen($tutorSegundoNombre);
                            $longitudSegundoNomProf = strlen($profSegundoNombre);
                            $verificacionPrimerNom = ($profPrimerNombre == $tutorPrimerNombre) ? true : false;
                            if($longitudSegundoNomTutor == $longitudSegundoNomProf)
                            {
                                $verificacionSegundoNom = ($profSegundoNombre == $tutorSegundoNombre) ? true : false;
                                Log::info("Caso longitud nombres iguales " . $verificacionPrimerNom . " " . $profPrimerNombre . " " . $profSegundoNombre . " " . $tutorPrimerNombre . " "  .$tutorSegundoNombre . " " .$verificacionSegundoNom );
                                if($verificacionPrimerNom && $verificacionSegundoNom)
                                {
                                    $profEncontrado = true;
                                    $profesionalEncontrado = $encontrado;
                                }
                                else
                                {
                                    if($verificacionPrimerNom)
                                    {
                                        $inicialProf = $profSegundoNombre{0};
                                        $inicialTutor = $tutorSegundoNombre{0};
                                        if($inicialProf == $inicialTutor)
                                        {
                                            $profEncontrado = true;
                                            $profesionalEncontrado = $encontrado;
                                        }

                                    }

                                }
                            }
                            else
                            {
                                Log::info("Caso longitud segundo nombre diferente");
                                Log::info("Segundos nombres: " . $profSegundoNombre . " " . $tutorSegundoNombre);

                                $inicialProf = $profSegundoNombre{0};
                                $inicialTutor = $tutorSegundoNombre{0};
                                Log::info("iniciales : " . $inicialProf . " " . $inicialTutor);
                                if($inicialProf == $inicialTutor)
                                {
                                    $profEncontrado = true;
                                    $profesionalEncontrado = $encontrado;
                                }
                            }
                        }

                        if($numeroNomTutor == 1)
                        {
                            $verificacionPrimerNom = ($profPrimerNombre == $tutorPrimerNombre) ? true : false;
                            if($verificacionPrimerNom)
                            {
                                $profEncontrado = true;
                                $profesionalEncontrado = $encontrado;
                            }

                        }

                    }
                    else
                    {
                        if($numeroNomTutor == 1 && $numeroNomProf == 2)
                        {
                            $verificacionPrimerNom = ($tutorPrimerNombre == $profPrimerNombre) ? true : false;
                            $verificacionSegundoNom = ($tutorPrimerNombre == $profSegundoNombre) ? true : false;
                            if($verificacionPrimerNom || $verificacionSegundoNom)
                            {
                                $profEncontrado = true;
                                $profesionalEncontrado = $encontrado;
                            }

                        }

                        if($numeroNomTutor == 2 && $numeroNomProf == 1)
                        {
                            $verificacionPrimerNom = ($profPrimerNombre == $tutorPrimerNombre) ? true : false;
                            $verificacionSegundoNom = ($profPrimerNombre == $tutorSegundoNombre) ? true : false;
                            if($verificacionPrimerNom || $verificacionSegundoNom)
                            {
                                $profEncontrado = true;
                                $profesionalEncontrado = $encontrado;
                            }
                            else
                            {
                                $nombreNuevo = normaliza($tutorPrimerNombre . $tutorSegundoNombre);
                                if($nombreNuevo == $profPrimerNombre)
                                {
                                    $profEncontrado = true;
                                    $profesionalEncontrado = $encontrado;
                                }
                            }
                        }
                    }
                }
                $contador++;
            }
            if($profesionalEncontrado != null)
            {
                Log::info("Profesional Encontrado: " . $profesionalEncontrado->nombre . $profesionalEncontrado->apellido_paterno . $profesionalEncontrado->apellido_materno);
                if(!$this->verificarRegistroExistente($tutor->id,$profesionalEncontrado->id))
                {
                    $exceptuarTutor = new ExceptuarTutor;
                    $exceptuarTutor->tutor_id = $tutor->id;
                    $exceptuarTutor->profesional_id = $profesionalEncontrado->id;
                    $exceptuarTutor->save();
                }
            }
        }
    }

    public function verificarRegistroExistente($idTutor,$idProf)
    {
        $respuesta = false;
        $registroEncontrado = ExceptuarTutor::where('tutor_id',$idTutor)->where('profesional_id',$idProf)->get()->first();
        if($registroEncontrado != null)
        {
            $respuesta = true;
        }
        return $respuesta;

    }

    public function normaliza($cadena)
    {
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }

    public function splitCadena($cadena)
    {
        $nombres = explode(" ",$cadena);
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
            $cadena = substr($cadena,0,$longitudCadena-1);
        }
        return $cadena;
    }

    public function char_at($cadena,$pos)
    {
        if(strlen($cadena)>0)
            return $cadena{$pos};
    }
}
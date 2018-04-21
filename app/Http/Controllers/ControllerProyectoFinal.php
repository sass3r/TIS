<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\PerfilProyecto;
use App\Carrera;
use App\Modalidad;
use App\Estudiante;
use App\ObjetivoEspecifico;
use App\AsignaTutor;
use App\Profesional;
use App\Area;
use Log;
use DB;
class ControllerProyectoFinal extends Controller
{

    public function index()
    {
        //
    }
    public function importarCSVsistemas(Request $request)
    {
        \Excel::load($request->excel,function($reader)
        {
            $excel = $reader->get();
            $perfil = $excel['1'];
            // foreach ($perfil as $lista)
            // {
            //     $asignarTutor = new AsignaTutor;
            //     $proyecto = new PerfilProyecto;
            //     $proyecto->titulo = trim($lista->titulo_proyecto_final);
            //     $proyecto->objetivo_general = $lista->objetivo_general;
            //     $nombre = Carrera::where('nombre',$lista->carrera)->get()->last();
            //     if($nombre == NULL)
            //     {
            //       $carrera = new Carrera;
            //       $carrera->nombre = $lista->carrera;
            //       $carrera->save();
            //       $proyecto->carrera_id = $carrera->id;
            //     }
            //     else
            //     {
            //         $proyecto->carrera_id = $nombre->id;
            //     }
            //     $modalidadNombre = Modalidad::where('nombre',$lista->modalidad_titulacion)->get()->last();
            //
            //     if ($modalidadNombre == NULL)
            //     {
            //         $modalidad = new Modalidad;
            //         $modalidad->nombre = $lista->modalidad_titulacion;
            //         $modalidad->save();
            //         $proyecto->modalidad_id = $modalidad->id;
            //     }
            //     else
            //     {
            //       $proyecto->modalidad_id = $modalidadNombre->id;
            //     }
            //     $nombreArea = Area::where('nombre',$lista->area)->get()->last();
            //
            //     if($nombreArea == NULL)
            //     {
            //       $area = new Area;
            //       $area->nombre = trim($lista->area);
            //       $area->index = $this->normaliza($lista->area);
            //       $area->save();
            //       $proyecto->area_id = $area->id;
            //     }
            //     else
            //     {
            //         $proyecto->area_id = $nombreArea->id;
            //     }
            //     $proyecto->save();
            //     //Profesional
            //     $nombreProfesional = Profesional::where('nombre','=',$lista->nombre_tutor)
            //                                       ->where('apellido_paterno','=',$lista->apellido_paterno_tutor)
            //                                       ->get()
            //                                       ->last();
            //     if($nombreProfesional == NULL)
            //     {
            //         $profesional = new Profesional();
            //         $nombre = $lista->nombre_tutor;
            //         $apellido_paterno = $lista->apellido_paterno_tutor;
            //         $apellido_materno = $lista->apellido_materno_tutor;
            //         $nombre_normal = $this->normaliza($nombre);
            //         $apellido_paterno_normal = $this->normaliza($apellido_paterno);
            //         $apellido_materno_normal = $this->normaliza($apellido_materno);
            //         $index = $nombre_normal . " " . $apellido_paterno_normal . " " .$apellido_materno_normal;
            //         $profesional->index = $index;
            //         $profesional->nombre = $lista->nombre_tutor;
            //         $profesional->apellido_paterno = $lista->apellido_paterno_tutor;
            //         $profesional->apellido_materno = $lista->apellido_materno_tutor;
            //         $profesional->docente = false;
            //         $profesional->estado = 'Habilitado';
            //         $profesional->save();
            //
            //         $asignarTutor->proyecto_id = $proyecto->id;
            //         $asignarTutor->profesional_id = $profesional->id;
            //         $asignarTutor->tutor = true;
            //         $asignarTutor->save();
            //     }
            //     else{
            //         $asignarTutor->proyecto_id = $proyecto->id;
            //         $asignarTutor->profesional_id = $nombreProfesional->id;
            //         $asignarTutor->tutor = true;
            //         $asignarTutor->save();
            //     }
            //
            //     // dd($asignarTutor);
            //     $estudiante = new Estudiante;
            //     $estudiante->proyecto_id = $proyecto->id;
            //     $estudiante->nombre = $lista->nombre_postulante;
            //     $estudiante->apellido_paterno = $lista->apellido_paterno_postulante;
            //     $estudiante->apellido_materno = $lista->apellido_materno_postulante;
            //     $estudiante->save();
            //
            // }
        });

      $fecha = getDate();
      return $this->mensaje($fecha);
    }

    public function importarCSVinformatica(Request $request)
    {

        \Excel::load($request->excel,function($reader){
              Log::info("Migrando proyectos de informatica");
              $excel = $reader->get();
              $perfil = $excel['0'];
              Log::info("Cantidad de registros a importar " . count($perfil));
              //dd($perfil);
              foreach ($perfil as $lista) {
                  if($lista->titulo_proyecto_final == NULL){
                      Log::info("Se encontro una fila nula abortar operacion todos los proyectos fueron migrados");
                      break;
                  }
                  $asignarTutor = new AsignaTutor;
                  $proyecto = new PerfilProyecto;
                  $proyecto->titulo = trim($lista->titulo_proyecto_final);
                  $proyecto->objetivo_general = $lista->objetivo_general;
                  $nombre = Carrera::where('nombre',$lista->carrera)->get()->last();
                  if($nombre == NULL){
                    $carrera = new Carrera;
                    $carrera->nombre = $lista->carrera;
                    $carrera->save();
                    $proyecto->carrera_id = $carrera->id;
                  }
                  else
                  {
                      $proyecto->carrera_id = $nombre->id;
                  }
                  $modalidadNombre = Modalidad::where('nombre',$lista->modalidad_titulacion)->get()->last();
                  if ($modalidadNombre == NULL)
                  {
                      $modalidad = new Modalidad;
                      $modalidad->nombre = $lista->modalidad_titulacion;
                      $modalidad->save();
                      $proyecto->modalidad_id = $modalidad->id;
                      // dd($modalidad->nombre);
                  }
                  else{
                    $proyecto->modalidad_id = $modalidadNombre->id;
                  }
                  //Area
                  $nombreArea = Area::where('nombre',$lista->area)->get()->last();
                  // dd($nombreArea);
                  // dd($nombreArea);

                  if($nombreArea == NULL){
                    $area = new Area;
                    $area->nombre = trim($lista->area);
                    $area->index = $this->normaliza($lista->area);
                    $area->save();
                    $proyecto->area_id = $area->id;
                    // dd($area->nombre);
                  }
                  else{
                      $proyecto->area_id = $nombreArea->id;
                  }
                  $proyecto->save();
                  //Profesional
                  $nombreProfesional = Profesional::where('nombre','=',$lista->nombre_tutor)
                                                    ->where('apellido_paterno','=',$lista->apellido_paterno_tutor)
                                                    ->get()
                                                    ->last();
                  if($nombreProfesional == NULL){
                      $profesional = new Profesional();
                      $nombre = $lista->nombre_tutor;
                      $apellido_paterno = $lista->apellido_paterno_tutor;
                      $apellido_materno = $lista->apellido_materno_tutor;
                      $nombre_normal = $this->normaliza($nombre);
                      $apellido_paterno_normal = $this->normaliza($apellido_paterno);
                      $apellido_materno_normal = $this->normaliza($apellido_materno);
                      $index = $nombre_normal . " " . $apellido_paterno_normal . " " .$apellido_materno_normal;
                      $profesional->index = $index;
                      $profesional->nombre = $lista->nombre_tutor;
                      $profesional->apellido_paterno = $lista->apellido_paterno_tutor;
                      $profesional->apellido_materno = $lista->apellido_materno_tutor;
                      $profesional->docente = false;
                      $profesional->estado = 'Habilitado';
                      $profesional->save();

                      $asignarTutor->proyecto_id = $proyecto->id;
                      $asignarTutor->profesional_id = $profesional->id;
                      $asignarTutor->tutor = true;
                      $asignarTutor->save();
                  }
                  else{
                      $asignarTutor->proyecto_id = $proyecto->id;
                      $asignarTutor->profesional_id = $nombreProfesional->id;
                      $asignarTutor->tutor = true;
                      $asignarTutor->save();
                  }
                  $nombreEstudiante = Estudiante::where('nombre',$lista->nombre_postulante)
                                                    ->where('apellido_paterno',$lista->apellido_paterno_postulante)
                                                    ->get()
                                                    ->last();

                  if($nombreEstudiante ==  null){
                      $estudiante = new Estudiante;
                      $estudiante->proyecto_id = $proyecto->id;
                      $estudiante->nombre = $lista->nombre_postulante;
                      $estudiante->apellido_paterno = $lista->apellido_paterno_postulante;
                      $estudiante->apellido_materno = $lista->apellido_materno_postulante;
                      $estudiante->save();
                    }
                    else{
                      $estudiante->proyecto_id = $proyecto->id;
                      $estudiante->save();
                    }

              }
        });
        Log::info("importacion de proyectos terminada");
        return "importacion terminada";
      }
      public function validarExcelProyecto($excel){
        $valida = [];
        $valida['codigo'] = $excel->codigo == "codigo" ? 1 :0;
        $valida['titulo'] = ($excel->titulo_proyecto_final == "titulo proyecto final") ? 1 :0;
        $valida['nombre_tutor'] = ($excel->nombre_tutor == "nombre tutor") ? 1 :0;
        $valida['apellido_paterno_tutor'] = ($excel->apellido_paterno_tutor == "apellido paterno tutor") ? 1 :0;
        $valida['apellido_materno_tutor'] = ($excel->apellido_materno_tutor == "apellido materno tutor") ? 1 :0;
        $valida['nombre_postulante'] = ($excel->nombre_postulante == "nombre postulante") ? 1 :0;
        $valida['apellido_paterno_postulante'] = ($excel->apellido_paterno_postulante == "apellido paterno postulante") ? 1 :0;
        $valida['apellido_materno_postulante'] = ($excel->apellido_materno_postulante == "apellido materno postulante") ? 1 :0;
        $valida['objetivo_general'] = ($excel->objetivo_general == "objetivo general") ? 1 :0;
        $valida['area'] = ($excel->area == "area") ? 1 :0;
        $valida['modalidad'] = ($excel->modalidad_titulacion == "modalidad de titulacion") ? 1 :0;
        $valida['carrera'] = ($excel->carrera == "carrera") ? 1 :0;
        $valida['fecha_inicio'] = ($excel->fecha_inicio == "fecha inicio") ? 1 :0;
        $valida['periodo'] = ($excel->periodo == "periodo") ? 1 :0;
        return json_encode($valida);
      }

    public function normaliza($cadena){
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
    public function mensaje($fecha)
    {
        $rangoInicial ='';
        $rangoFinal   ='';
        $rangoInicio = $fecha['year'].'-'.$fecha['mon'].'-'.$fecha['wday'].' '.'00:00:00';
        $rangoFinal  = $fecha['year'].'-'.$fecha['mon'].'-'.$fecha['wday'].' '.'24:00:00';
        $mensaje[] = array("profesional"  => $this->mensajeProfesional($rangoInicio,$rangoFinal),
                 "asignar_tutor"=> $this->mensajeAsignaTutor($rangoInicio,$rangoFinal),
                 "carrera"      => $this->mensajeCarrera($rangoInicio,$rangoFinal),
                 "modalidad"    => $this->mensajeModalidad($rangoInicio,$rangoFinal),
                 "proyecto"     => $this->mensajeProyecto($rangoInicio,$rangoFinal),
                 "area"         => $this->mensajeArea($rangoInicio,$rangoFinal),
               );
        return json_encode($mensaje);
    }
    public function mensajeProfesional($rangoInicio,$rangoFinal)
    {
      $mensaje = "No se a modificado los Profesionales";
      $tamanio = Profesional::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
      if($tamanio != 0)
      {
          $mensaje = "Se modifico     :".$tamanio."      :Profesionales";
      }
      return $mensaje;
    }

    public function mensajeAsignaTutor($rangoInicio,$rangoFinal)
    {
      $mensaje = "No se a modificado las Asignacion de Tutor";
      $tamanio = AsignaTutor::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
      if($tamanio != 0)
      {
          $mensaje = "Se modifico    :".$tamanio."      :Asignacion de Tutor";
      }
      return $mensaje;
    }

    public function mensajeCarrera($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado las Carreras";
        $tamanio = Carrera::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
            $mensaje = "Se modifico    :".$tamanio."     : Carrera";
        }
        return $mensaje;
    }

    public function mensajeModalidad($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Modalidad";
        $tamanio = Modalidad::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico     :".$tamanio."       :Modalidad";
        }
        return $mensaje;
    }

    public function mensajeProyecto($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Proyecto";
        $tamanio = PerfilProyecto::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico  :".$tamanio."   :Proyecto";
        }
        return $mensaje;
    }

    public function mensajeArea($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Area";
        $tamanio = Area::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico   :".$tamanio."   Area";
        }
        return $mensaje;
    }
}

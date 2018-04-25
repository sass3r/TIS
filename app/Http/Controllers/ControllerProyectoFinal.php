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
use DB;
use Response;
//$page=0;
class ControllerProyectoFinal extends Controller
{
    public function importarCSVsistemas(Request $request)
    {
      $this->importarCSVcarrera($request);
    }

    public function importarCSVinformatica(Request $request)
    {
      $this->importarCSVcarrera($request);
    }
    public function importarCSVcarrera(Request $solicitud)
    {
      $mensaje = Array();
  		if ($solicitud->hasFile('excel'))
  		{
  			$archivo = $solicitud->file('excel');
  			if($archivo->isValid())
  			{
  				Log::info("archivo valido: " .$archivo);
  				$validacionTipoArchivo = $this->validarTipoArchivo($archivo);
  				if($validacionTipoArchivo)
  				{
            $archivoExcel = $solicitud->excel;
            \Excel::load($request->excel,function($reader)
            {
                $excel = $reader->get();
                $validacionExcelProfesional = $this->validarExcelProyectos($hojaExcel);
                if($validacionExcelProfesional){
                  $perfil = $excel;
                  foreach ($perfil as $lista)
                  {
                      if($lista->titulo_proyecto_final == NULL)
                      {
                          break;
                      }
                      $asignarTutor = new AsignaTutor;
                      $proyecto = new PerfilProyecto;
                      $proyecto->titulo = trim($lista->titulo_proyecto_final);
                      $proyecto->objetivo_general = $lista->objetivo_general;
                      $nombre = Carrera::where('nombre',$lista->carrera)->get()->last();
                      if($nombre == NULL)
                      {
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
                      }
                      else
                      {
                        $proyecto->modalidad_id = $modalidadNombre->id;
                      }
                      $nombreArea = Area::where('nombre',$lista->area)->get()->last();

                      if($nombreArea == NULL)
                      {
                        $area = new Area;
                        $area->nombre = trim($lista->area);
                        $area->index = $this->normaliza($lista->area);
                        $area->save();
                        $proyecto->area_id = $area->id;
                      }
                      else
                      {
                          $proyecto->area_id = $nombreArea->id;
                      }

                      $proyecto->codigo = $lista->codigo;
                      $proyecto->fecha_inicio = $lista->fecha_inicio_gestion;
                      $proyecto->periodo = $lista->periodo;

                      $proyecto->save();

                      $nombreProfesional = Profesional::where('nombre','=',$lista->nombre_tutor)
                                                        ->where('apellido_paterno','=',$lista->apellido_paterno_tutor)
                                                        ->get()
                                                        ->last();
                      if($nombreProfesional == NULL)
                      {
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
                      else
                      {
                          $asignarTutor->proyecto_id = $proyecto->id;
                          $asignarTutor->profesional_id = $nombreProfesional->id;
                          $asignarTutor->tutor = true;
                          $asignarTutor->save();
                      }
                      $nombreEstudiante = Estudiante::where('nombre',$lista->nombre_postulante)
                                                        ->where('apellido_paterno',$lista->apellido_paterno_postulante)
                                                        ->get()
                                                        ->last();
                      if($nombreEstudiante ==  null)
                      {
                          $estudiante = new Estudiante;
                          $estudiante->proyecto_id = $proyecto->id;
                          $estudiante->nombre = $lista->nombre_postulante;
                          $estudiante->apellido_paterno = $lista->apellido_paterno_postulante;
                          $estudiante->apellido_materno = $lista->apellido_materno_postulante;
                          $estudiante->proyecto_id = $proyecto->id;
                          $estudiante->save();
                        }
                        else
                        {
                          $nombreEstudiante->proyecto_id = $proyecto->id;
                          $nombreEstudiante->save();
                        }
                  }
                  $fecha = getDate();
                  $mensaje = $this->mensaje($fecha);
                }
                else
                {
                    Log::info("Archivo incorrecto");
                    $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo Excel enviado no corresponde a Profesionales");
                }

            });
          }
          else
  				{
  					Log::info("Archivo incorrecto");
            $mensaje = array("titulo"=>"Error","mensaje"=>"El formato del archivo enviado debe ser Excel");
  				}
      }
      else{
        $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no es valido");
		  }
    }
		else
		{
		    $mensaje = array("titulo"=>"Error","mensaje"=>"No se envio el archivo");
		}
    return Response::json($mensaje,200);
  }

  private function validarExcelProyectos($hojaExcel)
  {
      $respuesta = false;
      $primeraFila = $hojaExcel['0'];
      $tipo = $primeraFila instanceof CellCollection;
      if($tipo)
      {
          $arrayFila = json_decode(json_encode($primeraFila),true);
          $arraySize = count($arrayFila);
          Log::info("array size: ".$arraySize);
          if($arraySize == 14)
          {
              $columnas = array_keys($arrayFila);
              $codigo = 'codigo' == $columnas['0'];
              $titulo = 'titulo_proyecto_final' == $columnas['1'];
              $nombre_t = 'nombre_tutor' == $columnas['2'];
              $a_p_tutor = 'apellido_paterno_tutor' == $columnas['3'];
              $a_m_tutor = 'apellido_materno_tutor' == $columnas['4'];
              $nombre_p = 'nombre_postulante' == $columnas['5'];
              $a_p_postulante = 'apellido_paterno_postulante' == $columnas['6'];
              $a_m_postulante = 'apellido_materno_postulante' == $columnas['7'];
              $objetivo_g = 'objetivo_general' == $columnas['8'];
              $areas = 'area' == columnas['9'];
              $modalidades = 'modalidad' == $columnas['10'];
              $carreras = 'carrera' == $columnas['11'];
              $incio = 'fecha_inicio' == $columnas['12'];
              $perido = 'periodo' == $columnas['13'];

              if($codigo&&$titulo&&$nombre_t&&$a_p_tutor&&$a_m_tutor&&$nombre_p&&$a_p_postulante&&$a_m_postulante&&$objetivo_g&&$areas&&$modalidades&&$carreras&&$incio&&$perido)
                  $respuesta = true;
          }
      }
      return $respuesta;
  }

  private function validarTipoArchivo($archivo)
  {
      $respuesta = false;
      $tipoArchivo = $archivo->getClientMimeType();
      if($tipoArchivo == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")
          $respuesta = true;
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

    public function mensaje($fecha)
    {
        $rangoInicial ='';
        $rangoFinal   ='';
        $mes = $fecha['mon'];
        $dia = $fecha['mday'];
        if($dia < 10)
        {
          $dia = '0'.$fecha['wday'];
          if($mes <10)
          {
            $mes='0'.$fecha['mon'];
            $rangoInicio = $fecha['year'].'-'.$mes.'-'.$dia.' '.'00:00:00';
            $rangoFinal  = $fecha['year'].'-'.$mes.'-'.$dia.' '.'23:59:59';
          }
          else{
            $rangoInicio = $fecha['year'].'-'.$mes.'-'.$dia.' '.'00:00:00';
            $rangoFinal  = $fecha['year'].'-'.$mes.'-'.$dia.' '.'23:59:59';
          }
        }
        else
        {
          $rangoInicio = $fecha['year'].'-'.$fecha['mon'].'-'.$fecha['mday'].' '.'00:00:00';
          $rangoFinal  = $fecha['year'].'-'.$fecha['mon'].'-'.$fecha['mday'].' '.'23:59:59';
        }
        $mensaje = array("profesional"  => $this->mensajeProfesional($rangoInicio,$rangoFinal),
                 "asignar_tutor"=> $this->mensajeAsignaTutor($rangoInicio,$rangoFinal),
                 "carrera"      => $this->mensajeCarrera($rangoInicio,$rangoFinal),
                 "modalidad"    => $this->mensajeModalidad($rangoInicio,$rangoFinal),
                 "proyecto"     => $this->mensajeProyecto($rangoInicio,$rangoFinal),
                 "area"         => $this->mensajeArea($rangoInicio,$rangoFinal),
               );
        return $mensaje;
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

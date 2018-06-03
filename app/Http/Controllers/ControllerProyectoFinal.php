<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ControllerAreaProyecto;
use App\Http\Controllers\ControllerProyectoTutor;
use App\Http\Controllers\ControllerProyectoEstudiante;
use App\Http\Controllers\ControllerEstudiante;
use App\Http\Controllers\ControllerExceptuarTutor;

use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\SheetCollection;
use Maatwebsite\Excel\Collections\RowCollection;

use App\PerfilProyecto;
use App\Carrera;
use App\Modalidad;
use App\Estudiante;
use App\ObjetivoEspecifico;
use App\AsignaTutor;
use App\Profesional;
use App\Area;


use DB;
use Log;
use Response;

class ControllerProyectoFinal extends Controller
{

    public function importarExcelCarrera(Request $request)
    {
        //set_time_limit(300);
        $mensaje =Array();
        if($request->hasFile('excel'))
        {
          $archivo = $request->file('excel');
          if($archivo->isValid())
          {
            $validarTipoArchivo = $this->validarTipoArchivo($archivo);
            if($validarTipoArchivo)
            {
              Log::info("Iniciando importacion proyecto");
              \Excel::load($request->excel,function($reader) use (&$mensaje)
              {
                  $excel = $reader->get();
                  $validacionExcel = $this->validarExcel($excel);
                  if($validacionExcel)
                  {
                      $excel_proyecto = $excel['2'];
                      $excel_estudiante = $excel['3'];

                      $estudiante = new ControllerEstudiante;
                      $estudiante->procesarEstudiante($excel_estudiante);

                      $validacionExcelProyectos = $this->validarExcelProyecto($excel_proyecto);
                      if($validacionExcelProyectos)
                      {
                         $this->migrar($excel_proyecto,$mensaje);
                      }
                      else
                      {
                          Log::info("Archivo no corresponde a proyectos");
                          $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
                      }
                      $excelAreaProyecto = $excel['4'];
                      $excelProyectoTutor = $excel['5'];
                      $excelProyectoEstudiante = $excel['6'];
                      $areaProyecto = new ControllerAreaProyecto;
                      $proyectoTutor = new ControllerProyectoTutor;
                      $proyectoEstudiante = new ControllerProyectoEstudiante;
                      $areaProyecto->procesarAreaProyecto($excelAreaProyecto, $mensaje);
                      $proyectoTutor->procesarProyectoTutor($excelProyectoTutor, $mensaje);
                      $proyectoEstudiante->procesarProyectoEstudiante($excelProyectoEstudiante);
                      $exceptuarTutor = new App\ControllerExceptuarTutor;
                      $exceptuarTutor->relacionarProfesionalTutor();
                  }
                  else
                  {
                      Log::info("Archivo no corresponde a proyectos");
                      $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
                  }
              });
            }
            else
    				{
    					Log::info("Archivo incorrecto");
              $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no corresponde al formato Excel");
    				}
          }
          else{
              $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no es valido");
          }
        }
        else{
          $mensaje = array("titulo"=>"Error","mensaje"=>"No se envio el archivo");
        }
        return $mensaje;
    }

    private function validarExcelProyecto($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;

        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            Log::info("array size: ".$arraySize);
            if($arraySize >= 14)
            {
                $columnas = array_keys($arrayFila);
                $columna01 = ($columnas['0'] == "codigo" && $columnas['1'] == "codigo_tesis") ? true : false;
                //$codigo_proyecto = ($columnas['1'] == "") ? true : false;
                $columna23 = ($columnas['2'] == "nombre" && $columnas['3'] == "descripcion") ? true : false;
                //$descripcion = ($columnas['3'] == "") ? true : false;
                $columna46 = ($columnas['4'] == "estado" && $columnas['6'] == "cod_ges_fec") ? true : false;
                // $codigo_gestion_ini_proyecto = ($columnas['5'] == "") ? true : false;
                $columna78 = ($columnas['7'] == "cod_ges_per_ini" && $columnas['8'] == "cod_ges_per_fin") ? true : false;
                // $cod_ges_fec = ($columnas['7'] == "") ? true : false;
                $columna910 = ($columnas['9'] == "fecha_registro" && $columnas['10'] == "cod_mod") ? true : false;
                // $cod_mod = ($columnas['9'] == "") ? true : false;
                $columna1112 = ($columnas['11'] == "cod_emp" && $columnas['12'] == "cod_are_emp") ? true : false;
                // $fecha_registro = ($columnas['11'] == "") ? true : false;
                $columna1314 = ($columnas['13'] == "objetivo_gral") ? true : false;
                // $objetivo_general = ($columnas['13'] == "") ? true : false;
                $res = ($columna01 && $columna23 && $columna46 && $columna78 && $columna910 && $columna1112 && $columna1314);
                // dd($res);
                if($res)
                {
                  $respuesta = true;
                }
            }
        }
        return $respuesta;
    }

    private function validarExcel($excel)
    {
      $res = false;
      $tipo = $excel instanceof SheetCollection;
      if($tipo)
      {
        $data = $excel->toArray();
        if(count($data)==7)
        {
          $hojaModalidad = $excel['0'];
          $hojaGestionPer = $excel['1'];
          $hojaTesis = $excel['2'];
          $hojaEstudiante = $excel['3'];
          $hojaAreaTesis = $excel['4'];
          $hojaTesisResponsable = $excel['5'];
          $hojaEstudianteTesis = $excel['6'];
          $verificacionModalidad = ($hojaModalidad->getTitle() == "modalidad") ? true : false;
          $verificacionGestionPer = ($hojaGestionPer->getTitle() == "gestion_per") ? true : false;
          $verificacionTesis = ($hojaTesis->getTitle() == "tesis") ? true : false;
          $verificacionEstudiante = ($hojaEstudiante->getTitle() == "estudiante") ? true : false;
          $verificacionAreaTesis = ($hojaAreaTesis->getTitle() == "are_tes") ? true : false;
          $verificacionTesisResponsable = ($hojaTesisResponsable->getTitle() == "tes_res") ? true : false;
          $verificacionEstudianteTesis = ($hojaEstudianteTesis->getTitle() == "est_tes") ? true : false;
          if($verificacionModalidad && $verificacionGestionPer && $verificacionTesis && $verificacionEstudiante && $verificacionAreaTesis && $verificacionTesisResponsable && $verificacionEstudianteTesis)
          {
            $res = true;
          }
        }
      }
      return $res;
    }

    private function validarTipoArchivo($archivo)
    {
      $respuesta = false;
      $tipoArchivo = $archivo->getMimeType();
      if($tipoArchivo == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")
      {
          $respuesta = true;
      }
      return $respuesta;
    }

    public function migrar($excel,&$mensaje)
    {
          $repetidos = array();
          foreach ($excel as $lista)
          {
              if($lista->nombre != NULL)
              {
                $existe = $this->existe($lista);

                if($existe == false){
                  $this->insertarproyecto($lista, $mensaje);
                }
                else{
                  $cadena = "Repetido  :".$lista->codigo_tesis."  ".$lista->nombre;
                  array_push($repetidos, array('repetido'=>$cadena));
                  $mensaje = array('titulo'=>"Error",'mensaje'=>"El archivo ya ha sido migrado en el sistema anteriormente", 'repetido'=>$repetidos);
                }
              }
              else{
                break;
              }
         }
         return $mensaje;
    }
    public function insertarproyecto($lista,&$mensaje){
      $proyecto = new PerfilProyecto;
      $proyecto->id = $lista->codigo;
      $proyecto->codigo_proyecto = $lista->codigo_tesis;
      $proyecto->titulo = $lista->nombre;
      $nombreNormalizado = $this->normaliza($proyecto->titulo);
      $proyecto->indice = $nombreNormalizado;
      $proyecto->descripcion = $lista->descripcion;
      $proyecto->estado = $lista->estado;
      $proyecto->codigo_gestion_ini_proyecto = $lista->cod_ges_per_ini;
      $proyecto->codigo_gestion_fin_proyecto = $lista->cod_ges_per_fin;
      $proyecto->cod_ges_fec = $lista->cod_ges_fec;// codigo de la fecha

      $proyecto->fecha_registro = $lista->fecha_registro;
      $proyecto->cod_mod = $lista->cod_mod;
      $proyecto->cod_emp = $lista->cod_emp;
      $proyecto->fecha_registro = $lista->fecha_registro;
      $proyecto->area_emp = $lista->cod_are_emp;
      $proyecto->objetivo_general = $lista->objetivo_gral;
      $proyecto->save();
      $mensaje = array('titulo'=>"Correcto",'mensaje'=>"Proceso Completado");
      return $mensaje;
    }

    public function existe($lista){
        $respuesta = false;
        $existe = PerfilProyecto::where("titulo",'=',$lista->nombre)
                                ->where('id','=',$lista->codigo)
                                ->get()->last();
        if($existe != NULL)
        {
          $respuesta = true;
        }
        return $respuesta;
    }

    public function existeProyecto($id){
        $respuesta = false;
        $existe = PerfilProyecto::where('id',$id)->get()->last();
        if($existe != NULL)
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
    public function mensaje($fecha,&$mensaje)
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

    public function buscar($terminoBusqueda,$pagina)
    {
        $terminoBusqueda = $this->normaliza($terminoBusqueda);
        $primerTermino = $terminoBusqueda.'%';
        $segundoTermino = '%'.$terminoBusqueda.'%';
        $tercerTermino = '%'.$terminoBusqueda;
        $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
        $proyectosEncontrados = PerfilProyecto::where(function($consulta) use ($terminosClave) {
            foreach($terminosClave as $terminoClave)
            {
                $consulta->orWhere('indice','like',$terminoClave);
            }
        });
        Paginator::currentPageResolver(function() use ($pagina){
                return $pagina;

        });
        $proyectosPaginados = $proyectosEncontrados->paginate(15);
        return Response::json($proyectosPaginados,200);
    }
}

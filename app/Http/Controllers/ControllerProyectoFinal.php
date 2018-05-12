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
use Log;
use Response;
//$page=0;
class ControllerProyectoFinal extends Controller
{

    public function importarExcelCarrera(Request $request)
    {
        $mensaje =array();
        Log::info("Iniciando importacion proyecto");
        \Excel::load($request->excel,function($reader) use (&$mensaje)
        {
          // $perfil = $excel;
            $excel = $reader->get();
            $excel_proyecto = $excel['2'];
            // dd($excel_proyecto);
            $this->migrar($excel_proyecto,$mensaje);
        });

        return $mensaje;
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
                  $mensaje = array('mensaje'=>"el proyecto ya existe", 'repetido'=>$repetidos);
                }
              }
              else{
                break;
              }
         }
         return $mensaje;
    }
    public function insertarproyecto($lista,&$mensaje){
      //dd($lista);
      $proyecto = new PerfilProyecto;
      $proyecto->id = $lista->codigo;
      $proyecto->codigo_proyecto = $lista->codigo_tesis;
      $proyecto->titulo = $lista->nombre;
      $nombreNormalizado = $this->normaliza($lista->titulo);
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
      // dd($proyecto);
      $mensaje = array('mensaje'=>"se inserto con exito");
      return $mensaje;
    }

    public function existe($lista){
        // dd($lista);
        $respuesta = false;
        $existe = PerfilProyecto::where("titulo",'=',$lista->nombre)
                                ->where('codigo_proyecto','=',$lista->codigo_tesis)->get();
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
}

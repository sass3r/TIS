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
        Log::info("Iniciando importacion proyecto");
        \Excel::load($request->excel,function($reader)
        {
            $excel = $reader->get();
            $perfil = $excel['2'];
            dd($excel);
            $proyecto = $this->migrar($excel);
        });
        return $proyecto;
        // $fecha = getDate();
        // return json_encode($this->mensaje($fecha));
    }

    public function migrar($excel)
    {
          foreach ($perfil as $lista)
          {
              if($lista->nombre != NULL)
              {
                $exite = $this->existe($lista);
                if(!$exite){
                  $proyecto = $this->insertarproyecto($lista);
                }
                else{
                  log::info("el proyecto" . $proyecto->id . " " . $proyecto->titulo . "ya existe");
                  $proyecto = "el proyecto ya existe";
                }
              }
              else{
                break;
              }
         }
         return $proyecto;
    }
    public function insertarproyecto($lista){
      $proyecto = new PerfilProyecto;
      $proyecto->codigo = $lista->codigo;
      $proyecto->codigo_proyecto = $lista->codigo_tesis;
      $proyecto->titulo = $lista->nombre;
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
      return "se inserto con exito";
    }

    public function existe($lista){
        $existe = PerfilProyecto::where('titulo',$lista->nombre)->get();
        return $existe;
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

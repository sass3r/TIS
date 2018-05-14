<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ControllerProyectoTutor extends Controller
{
  public function procesarProyectoTutor(Request $excel,&$mensaje){

    $validacionExcelAreaProyecto = $this->validarExcelAreaProyecto($excel);
    if($validacionExcelAreaProyecto)
    {
        $this->migrar($excel,$mensaje);
    }
    else
    {
        Log::info("Archivo no corresponde a Tutor de Proyectos");
        $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo Excel enviado no corresponde a Tutor de Proyectos <br/> Por favor, inténtelo de nuevo");
    }
    return $mensaje;
  }

  private function validarExcelAreaProyecto($hojaExcel)
  {
      $respuesta = false;
      $primeraFila = $hojaExcel['0'];
      $tipo = $primeraFila instanceof CellCollection;
      if($tipo)
      {
          $arrayFila = json_decode(json_encode($primeraFila),true);
          $arraySize = count($arrayFila);
          Log::info("array size: ".$arraySize);
          if($arraySize >= 1)
          {
              $columnas = array_keys($arrayFila);
              $columna01 = ($columnas['0'] == "cod_tes" && $columnas['1'] == "cod_res") ? true : false;
              //$columna2 = ($columnas['2'] == "cod_tip_res") ? true : false;
              // $res = ($columna01 && $columna2) ? true : false;
              // if($res){
              if($columna01)
              {
                $respuesta = true;
              }
          }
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
                $this->insertarAreaProyecto($lista, $mensaje);
              }
              else{
                $cadena = "Repetido  :".$lista->codigo_tesis."  ".$lista->nombre;
                array_push($repetidos, array('repetido'=>$cadena));
                $mensaje = array('mensaje'=>"El area de proyecto ya existe", 'repetido'=>$repetidos);
              }
            }
            else{
              break;
            }
       }
       return $mensaje;
  }
  public function insertarTutorProyecto($lista,&$mensaje){
    $tutorProyecto = new AreaProyecto;
    $tutorProyecto->proyecto_id = $lista->cod_tes;
    $tutorProyecto->tutor_id = $lista->cod_res;

    $tutorProyecto->save();
    $mensaje = array('mensaje'=>"se inserto con exito");
    return $mensaje;
  }

  public function existe($lista){
      $respuesta = false;
<<<<<<< HEAD
      $existe = AreaProyecto::where("proyecto_id",'=',$lista->cod_tes)
=======
      $existe = ProyectoTutor::where("proyecto_id",'=',$lista->cod_tes)
>>>>>>> migracion de proyecto Tutor
                              ->where('tutor_id','=',$lista->cod_are)->get()->last();
      if($existe != NULL)
      {
        $respuesta = true;
      }
      return $respuesta;
  }
}

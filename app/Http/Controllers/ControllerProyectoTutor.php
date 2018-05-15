<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use App\ProyectoTutor;
//use App\AreaProyecto;
use Log;

class ControllerProyectoTutor extends Controller
{
  public function procesarProyectoTutor($excel,&$mensaje)
  {
    // dd($excel);
    $validacionExcelProyectoTutor = $this->validarExcelProyectoTutor($excel);
    // dd($validacionExcelProyectoTutor);
    if($validacionExcelProyectoTutor)
    {
        $this->migrar($excel,$mensaje);
    }
    return $mensaje;
  }

  private function validarExcelProyectoTutor($hojaExcel)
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
              // dd($columnas);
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
        // dd($excel);
        $repetidos = array();
        foreach ($excel as $lista)
        {
            if($lista->cod_tes != NULL)
            {
              $existe = $this->existe($lista);
              // dd($existe);
              if($existe == false)
              {
                $this->insertarTutorProyecto($lista, $mensaje);
              }

            }
            else{
              break;
            }
       }
  }

  public function insertarTutorProyecto($lista,&$mensaje){
    $tutorProyecto = new ProyectoTutor;
    $tutorProyecto->proyecto_id = $lista->cod_tes;
    $tutorProyecto->tutor_id = $lista->cod_res;
    $tutorProyecto->save();
  }

  public function existe($lista){
      // dd($lista);
      $respuesta = false;
      // dd($respuesta);
      $existe = ProyectoTutor::where("proyecto_id",$lista->cod_tes)
                              ->where('tutor_id',$lista->cod_are)->get()->last();
      // dd($existe);
      if($existe != NULL)
      {
        $respuesta = true;
      }
      return $respuesta;
  }
}

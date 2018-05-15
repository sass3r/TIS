<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;

use App\AreaProyecto;

use DB;
use Log;
use Response;

class ControllerAreaProyecto extends Controller
{
    public function procesarAreaProyecto($excel, &$mensaje)
    {
        // dd($excel);
        $validacionExcelAreaProyecto = $this->validarExcelAreaProyecto($excel);
        // dd($validacionExcelAreaProyecto);
        if($validacionExcelAreaProyecto)
        {
            $this->migrar($excel,$mensaje);
        }
        else
        {
            Log::info("Archivo no corresponde a Areas de Proyectos");
            $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo Excel enviado no corresponde a Areas de Proyectos <br/> Por favor, inténtelo de nuevo");
        }
        dd($mensaje);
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
            if($arraySize >= 2)
            {
                $columnas = array_keys($arrayFila);
                $columna01 = ($columnas['0'] == "cod_are" && $columnas['1'] == "cod_tes") ? true : false;
                if($columna01)
                {
                  $respuesta = true;
                }
            }
        }
        return $respuesta;
    }

    public function migrar($excel, &$mensaje)
    {
          $repetidos = array();
          // dd($excel);
          foreach ($excel as $lista)
          {
              if($lista->cod_tes != NULL)
              {
                $existe = $this->existe($lista);
                //dd($existe);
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
    public function insertarAreaProyecto($lista, &$mensaje){
      $areaProyecto = new AreaProyecto;
      $areaProyecto->proyecto_id = $lista->cod_tes;
      $areaProyecto->area_id = $lista->cod_are;
      // dd($areaProyecto);
      $areaProyecto->save();
      $mensaje = array('mensaje'=>"se inserto con exito");
      return $mensaje;
    }

    public function existe($lista){
        $respuesta = false;
        $existe = AreaProyecto::where("proyecto_id",'=',$lista->cod_tes)
                                ->where('area_id','=',$lista->cod_are)->get()->last();
        if($existe != NULL)
        {
          $respuesta = true;
        }
        return $respuesta;
    }
}

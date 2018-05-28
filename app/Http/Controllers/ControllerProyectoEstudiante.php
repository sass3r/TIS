<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ControllerProyectoFinal;

use App\ProyectoEstudiante;

use Log;

class ControllerProyectoEstudiante extends Controller
{
  public function procesarProyectoEstudiante($excel)
  {
    $validacionExcelProyectoEstudiante = $this->validarExcelproyectoEstudiante($excel);
    if($validacionExcelProyectoEstudiante)
    {
        $this->migrar($excel);
    }
  }

  private function validarExcelproyectoEstudiante($hojaExcel)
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
              $columna01 = ($columnas['0'] == "cod_est" && $columnas['1'] == "cod_tes") ? true : false;

              if($columna01)
              {
                $respuesta = true;
              }
          }
      }
      return $respuesta;
  }

  public function migrar($excel)
  {
        $proyecto = new ControllerProyectoFinal;
        $repetidos = array();
        foreach ($excel as $lista)
        {
            if($lista->cod_tes != NULL)
            {
              $existe = $this->existe($lista);
              $idProyecto = $lista->cod_tes;
              $existeProyecto = $proyecto->existeProyecto($idProyecto);
              if($existe == false)
              {
                if($existeProyecto == true)
                {
                  $this->insertarProyectoEstudiante($lista);
                }
              }
            }
            else{
              break;
            }
       }
  }

  public function insertarProyectoEstudiante($excel)
  {
     $proyectoEstudiante = new ProyectoEstudiante;
     $proyectoEstudiante->proyecto_id = $excel->cod_tes;
     $proyectoEstudiante->estudiante_id = $excel->cod_est;
     $proyectoEstudiante->save();
  }
  //codigo	codigo_sis	nombre	ape_pat	ape_mat	telefono	direccion	correo	ci	dir_foto	cod_cue
  public function existe($estudiante){
      $existe = false;
      $verifica = ProyectoEstudiante::where('estudiante_id',$estudiante->cod_est)
                            ->where('proyecto_id',$estudiante->cod_tes)->get()->last();
      if($verifica != null){
        $existe = true;
      }
      return $existe;
  }
}

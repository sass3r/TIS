<?php
/**
 * Created by PhpStorm.
 * User: FAMILY
 * Date: 28/6/2018
 * Time: 19:01
 */
namespace App\Servicios;

use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use App\ProyectoTutor;
use Log;

class ServicioProyectoTutor
{
    public function procesarProyectoTutor($excel)
    {
        // dd($excel);
        $validacionExcelProyectoTutor = $this->validarExcelProyectoTutor($excel);
        // dd($validacionExcelProyectoTutor);
        if($validacionExcelProyectoTutor)
        {
            $this->migrar($excel);
        }
        //return $mensaje;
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

    public function migrar($excel)
    {
        $repetidos = array();
        foreach ($excel as $lista)
        {
            if($lista->cod_tes != NULL)
            {
                $existe = $this->existe($lista);
                if($existe == false)
                {
                    $this->insertarTutorProyecto($lista);
                }

            }
            else{
                break;
            }
        }
    }

    public function insertarTutorProyecto($lista){
        $tutorProyecto = new ProyectoTutor;
        $tutorProyecto->proyecto_id = $lista->cod_tes;
        $tutorProyecto->tutor_id = $lista->cod_res;
        $tutorProyecto->save();
    }

    public function existe($lista){
        $respuesta = false;
        $existe = ProyectoTutor::where("proyecto_id",$lista->cod_tes)
            ->where('tutor_id',$lista->cod_are)->get()->last();
        if($existe != NULL)
        {
            $respuesta = true;
        }
        return $respuesta;
    }
}
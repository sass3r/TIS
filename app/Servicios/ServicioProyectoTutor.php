<?php

namespace App\Servicios;

use Maatwebsite\Excel\Collections\CellCollection;
use App\ProyectoTutor;

class ServicioProyectoTutor
{
    /**
     * @param $excel
     */
    public function procesarProyectoTutor($excel)
    {
        $validacionExcelProyectoTutor = $this->validarExcelProyectoTutor($excel);
        if($validacionExcelProyectoTutor)
        {
            $this->migrar($excel);
        }
    }

    /**
     * @param $hojaExcel
     * @return bool
     */
    private function validarExcelProyectoTutor($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;
        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            if($arraySize >= 1)
            {
                $columnas = array_keys($arrayFila);
                $columna01 = ($columnas['0'] == "cod_tes" && $columnas['1'] == "cod_res") ? true : false;
                if($columna01)
                {
                    $respuesta = true;
                }
            }
        }
        return $respuesta;
    }

    /**
     * @param $excel
     */
    public function migrar($excel)
    {
        $mientras = true;
        $cont = 0;
        while($mientras && $cont < count($excel))
        {
            $lista = $excel[$cont];
            if($lista->cod_tes != NULL)
            {
                $existe = $this->existe($lista);
                if($existe == false)
                {
                    $this->insertarTutorProyecto($lista);
                }
            }
            else{
                $mientras = false;
            }
            $cont++;
        }
    }

    /**
     * @param $lista
     */
    public function insertarTutorProyecto($lista){
        $tutorProyecto = new ProyectoTutor;
        $tutorProyecto->proyecto_id = $lista->cod_tes;
        $tutorProyecto->tutor_id = $lista->cod_res;
        $tutorProyecto->save();
    }

    /**
     * @param $lista
     * @return bool
     */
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
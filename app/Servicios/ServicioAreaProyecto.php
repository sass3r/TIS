<?php

namespace App\Servicios;
use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use App\AreaProyecto;
use DB;
use Log;

class ServicioAreaProyecto
{
    /**
     * @param $excel
     */
    public function procesarAreaProyecto($excel)
    {
        $validacionExcelAreaProyecto = $this->validarExcelAreaProyecto($excel);
        if($validacionExcelAreaProyecto)
        {
            $this->migrar($excel);
        }
    }

    /**
     * @param $hojaExcel
     * @return bool
     */
    private function validarExcelAreaProyecto($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;
        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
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
                    $this->insertarAreaProyecto($lista);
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
    public function insertarAreaProyecto($lista)
    {
        $areaProyecto = new AreaProyecto;
        $areaProyecto->proyecto_id = $lista->cod_tes;
        $areaProyecto->area_id = $lista->cod_are;
        $areaProyecto->save();
    }

    /**
     * @param $lista
     * @return bool
     */
    public function existe($lista)
    {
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
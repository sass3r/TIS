<?php

namespace App\Servicios;
use Maatwebsite\Excel\Collections\CellCollection;
use App\ProyectoEstudiante;
use App\PerfilProyecto;

class ServicioProyectoEstudiante
{
    /**
     * @param $excel
     */
    public function procesarProyectoEstudiante($excel)
    {
        $validacionExcelProyectoEstudiante = $this->validarExcelproyectoEstudiante($excel);
        if($validacionExcelProyectoEstudiante)
        {
            $this->migrar($excel);
        }
    }

    /**
     * @param $hojaExcel
     * @return bool
     */
    private function validarExcelproyectoEstudiante($hojaExcel)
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
                $columna01 = ($columnas['0'] == "cod_est" && $columnas['1'] == "cod_tes") ? true : false;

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
                $idProyecto = $lista->cod_tes;
                $existeProyecto = $this->existeProyecto($idProyecto);
                if($existe == false)
                {
                    if($existeProyecto == true)
                    {
                        $this->insertarProyectoEstudiante($lista);
                    }
                }
            }
            else{
                $mientras = false;
            }
            $cont++;
        }
    }

    /**
     * @param $id
     * @return bool
     */
    public function existeProyecto($id){
        $respuesta = false;
        $existe = PerfilProyecto::where('id',$id)->get()->last();
        if($existe != NULL)
        {
            $respuesta = true;
        }
        return $respuesta;
    }

    /**
     * @param $excel
     */
    public function insertarProyectoEstudiante($excel)
    {
        $proyectoEstudiante = new ProyectoEstudiante;
        $proyectoEstudiante->proyecto_id = $excel->cod_tes;
        $proyectoEstudiante->estudiante_id = $excel->cod_est;
        $proyectoEstudiante->save();
    }

    /**
     * @param $estudiante
     * @return bool
     */
    public function existe($estudiante)
    {
        $existe = false;
        $verifica = ProyectoEstudiante::where('estudiante_id',$estudiante->cod_est)
            ->where('proyecto_id',$estudiante->cod_tes)->get()->last();
        if($verifica != null){
            $existe = true;
        }
        return $existe;
    }
}
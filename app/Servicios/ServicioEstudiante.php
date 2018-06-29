<?php

namespace App\Servicios;
use Maatwebsite\Excel\Collections\CellCollection;
use App\Estudiante;
use Log;

class ServicioEstudiante
{
    /**
     * @param $excel
     */
    public function procesarEstudiante($excel)
    {
        $validacionExcelEstudiante = $this->validarExcelEstudiante($excel);
        if($validacionExcelEstudiante)
        {
            $this->migrar($excel);
        }
    }

    /**
     * @param $hojaExcel
     * @return bool
     */
    private function validarExcelEstudiante($hojaExcel)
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
                $columna01 = ($columnas['0'] == "codigo" && $columnas['1'] == "codigo_sis") ? true : false;
                $columna23 = ($columnas['2'] == "nombre" && $columnas['3'] =="ape_pat") ? true : false;
                $columna45 =($columnas['4'] == "ape_mat" && $columnas['5']=="telefono") ? true : false;
                $columna67 =($columnas['6'] =="direccion" && $columnas['7']=="correo") ? true : false;
                $columna8910 =($columnas['8'] =="ci" && $columnas['9']=="dir_foto" && $columnas['10']=="cod_cue") ? true : false;

                if($columna01 && $columna23 && $columna45 && $columna67 && $columna8910)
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
            if($lista->codigo != NULL)
            {
                $existe = $this->existe($lista);
                if($existe == false)
                {
                    $this->insertarEstudiante($lista);
                }

            }
            else
            {
                $mientras = false;
            }
            $cont++;
        }
    }

    /**
     * @param $excel
     */
    public function insertarEstudiante($excel)
    {
        $nombre = $excel->nombre;
        $apellidoPaterno = $excel->ape_pat;
        $apellidoMaterno = $excel->ape_mat;
        $nombreNormalizado = normaliza($nombre);
        $apellidoPatNormalizado = normaliza($apellidoPaterno);
        $apellidoMatNormalizado = normaliza($apellidoMaterno);
        $indice = $nombreNormalizado . " " . $apellidoPatNormalizado . " " . $apellidoMatNormalizado;
        $estudiante = new Estudiante;
        $estudiante->nombre = $excel->nombre;
        $estudiante->id = $excel->codigo;
        $estudiante->apellido_paterno = $excel->ape_pat;
        $estudiante->apellido_materno = $excel->ape_mat;
        $estudiante->codigo_sis = $excel->codigo_sis;
        $estudiante->ci = $excel->ci;
        $estudiante->telefono = $excel->telefono;
        $estudiante->direccion = $excel->direccion;
        $estudiante->email = $excel->correo;
        $estudiante->fotografia = $excel->dir_foto;
        $estudiante->nombre_cuenta = $excel->cod_cue;
        $estudiante->indice = $indice;
        $estudiante->save();
    }

    /**
     * @param $estudiante
     * @return bool
     */
    public function existe($estudiante)
    {
        $existe = false;
        $verifica = Estudiante::where('nombre',$estudiante->nombre)
            ->where('id',$estudiante->codigo)->get()->last();
        if($verifica != null){
            $existe = true;
        }
        return $existe;
    }
}
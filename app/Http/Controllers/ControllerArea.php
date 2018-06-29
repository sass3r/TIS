<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Area;
use Input;

class ControllerArea extends Controller
{
    /**
     * @return mixed
     */
    public function obtenerAreas()
    {
        $areas = Area::all();
        return Response::json($areas,200);
    }

    /**
     * @param Request $solicitud
     * @return mixed
     */
    public function crear(Request $solicitud)
    {
		$mensaje = Array();
        $nombre = $solicitud->nombre;
        $nombreNormalizado = normaliza($nombre);
        if(!$this->existeAreaRepetida($nombreNormalizado)){
            $descripcion = $solicitud->descripcion;
            $areaId = $solicitud->area_id;
            $area = new Area;
            $area->nombre = $nombre;
            $area->descripcion = $descripcion;
            $area->indice = $nombreNormalizado;
            if($areaId != null)
                $area->area_id = $areaId;
            $area->save();
            $mensaje = array("titulo"=>"Correcto","mensaje" => "Area registrada satisfactoriamente");
        }
        else
            $mensaje = array("titulo"=>"Error","mensaje" => "La area especificada ya existe en la base de datos");
        return Response::json($mensaje);
    }

    /**
     * @param $terminoBusqueda
     * @return mixed
     */
    public function buscar($terminoBusqueda)
    {
        $terminoBusqueda = normaliza($terminoBusqueda);
        $primerTermino = $terminoBusqueda.'%';
        $segundoTermino = '%'.$terminoBusqueda.'%';
        $tercerTermino = '%'.$terminoBusqueda;
        $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
        $areasEncontradas = Area::where(function($consulta) use ($terminosClave) {
            foreach($terminosClave as $terminoClave)
            {
                $consulta->orWhere('indice','like',$terminoClave);
            }
        });
        $areasPaginadas = $areasEncontradas->paginate(10);
        return Response::json($areasPaginadas,200);
    }

    /**
     * @param Request $solicitud
     * @return mixed
     */
    public function importarExcel(Request $solicitud)
    {
		$mensaje = Array();
		if ($solicitud->hasFile('excel'))
		{
			$archivo = $solicitud->file('excel');
			if($archivo->isValid())
			{
				$validacionTipoArchivo = $this->validarTipoArchivo($archivo);
				if($validacionTipoArchivo)
				{
					$archivoExcel = $solicitud->excel;
					\Excel::load($archivoExcel,function($lector) use (&$mensaje)
					{
						$hojaExcel = $lector->get();
						$validacionExcelAreas = $this->validarExcelAreas($hojaExcel);
                        if($validacionExcelAreas)
                            $this->procesarDatosExcel($hojaExcel,$mensaje);
                        else
                            $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
					});
				}
				else
                    $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no corresponde al formato Excel");
            }
            else
                $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no es valido");
		}
		else
		    $mensaje = array("titulo"=>"Error","mensaje"=>"No se envio el archivo");
		return Response::json($mensaje,200);
    }

    /**
     * @param $hojaExcel
     * @return bool
     */
    private function validarExcelAreas($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;
        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            if($arraySize >= 4)
            {
                $columnas = array_keys($arrayFila);
                $codigo = $columnas['0'];
                $nombre = $columnas['1'];
                $descripcion = $columnas['2'];
                $subarea = $columnas['3'];
                if( $codigo == "codigo" && $nombre == "nombre" && $descripcion == "descripcion" && $subarea == "cod_are")
                    $respuesta = true;
            }
        }
        return $respuesta;
    }

    /**
     * @param $fichero
     * @return bool
     */
    private function validarTipoArchivo($fichero)
    {
        $respuesta = false;
        $tipoArchivo = $fichero->getMimeType();
        if($tipoArchivo == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")
            $respuesta = true;
        return $respuesta;
    }

    /**
     * @param $hojaExcel
     * @param $mensaje
     */
    private function procesarDatosExcel($hojaExcel, &$mensaje)
    {
            $areasPendientes = Array();
            $repetidos = Array();
            foreach($hojaExcel as $fila)
            {
                $codigoArea = $fila->codigo;
                $nombre = trim($fila->nombre);
                $nombreNormalizado = normaliza($nombre);
                if(!$this->existeIdArea($codigoArea))
                {
                    $area = new Area;
                    $idActual = $area->idActual();
                    if($codigoArea != $idActual)
                        $idActual = $area->modificarId($codigoArea);
                    $descripcion = $fila->descripcion;
                    $areaId = intval($fila->cod_are);
                    $this->identificarArea($area,$fila);
                    $area->descripcion = $descripcion;
                    $this->relacionarSubArea($area,$fila,$areasPendientes);
                    $area->save();
                }
                else
                {
                    $repetido = "area existente id: " .$codigoArea ." nombre: " .$nombre;
                    array_push($repetidos,array("repetido"=>$repetido));
                }
            }
            $this->relacionarSubAreasPendientes($areasPendientes);
		    $mensaje = array("titulo"=>"Correcto","mensaje"=>"Proceso Completado","repetidos"=>$repetidos);
    }

    /**
     * @param $areasPendientes
     */
    private function relacionarSubAreasPendientes(&$areasPendientes)
    {
        foreach($areasPendientes as $pendiente)
        {
            $idArea = $pendiente['id'];
            $codigoArea = intval($pendiente['cod_are']);
            $fila = $pendiente['fila'];
            $area = Area::find($idArea);
            $area->update([
                'area_id' => $codigoArea
            ]);
            $this->identificarArea($area,$fila);
            $actualizacion = Array();
            array_push($actualizacion,array(
                'nombre' => $area->nombre,
                'indice' => $area->indice,
            ));
            $area->update($actualizacion);
        }
    }

    /**
     * @param $area
     * @param $fila
     * @param $areasPendientes
     */
    private function relacionarSubArea($area, $fila, &$areasPendientes)
    {
        $idActual = $area->idActual();
        $areaId = intval($fila->cod_are);
        if($areaId != 0)
        {
            if($areaId < $idActual)
                $area->area_id = $areaId;

            if($areaId > $idActual)
            {
                array_push($areasPendientes,array(
                    'id' => $idActual,
                    'cod_are' => $areaId,
                    'fila' => $fila
                ));
            }

            if($areaId == $idActual)
            {
                Log::info("Exception bucle encontrado: " .$idActual);
            }

        }
    }

    /**
     * @param $id
     * @return bool
     */
    private function existeIdArea($id)
    {
        $respuesta = false;
        $area = Area::where('id',$id)->first();
        if($area != null)
            $respuesta = true;
        return $respuesta;
    }

    /**
     * @param $nuevaArea
     * @return bool
     */
    private function existeArea($nuevaArea)
    {
        $respuesta = false;
        $nombre = trim($nuevaArea->nombre);
        $nombreNormalizado = normaliza($nombre);
        $area = Area::where('indice',$nombreNormalizado)->first();
        if($area != null){
            $areaId = $area->cod_are;
            $nuevaAreaId = $nuevaArea->cod_are;
            if($areaId == $nuevaAreaId)
                $respuesta = true;
        }
        return $respuesta;
    }

    /**
     * @param $nombreNormalizado
     * @return bool
     */
    private function existeAreaRepetida($nombreNormalizado)
    {
        $respuesta = false;
        $area = Area::where('indice',$nombreNormalizado)->first();
        if($area != null)
            $respuesta = true;
        return $respuesta;
    }

    /**
     * @param $area
     * @param $fila
     */
    private function identificarArea($area, $fila)
    {
        $nombre = trim($fila->nombre);
        $nombreNormalizado = normaliza($nombre);
        $areaId = intval($fila->cod_are);
        if($areaId != 0)
        {
            $areaPadre = Area::where('id',$areaId)->first();
            $nombreAreaPadre = "";
            $indiceAreaPadre = "";
            if($areaPadre != null)
            {
                $nombreAreaPadre = $areaPadre->nombre;
                $indiceAreaPadre = normaliza($nombreAreaPadre);
            }
            $nombre = $nombre . " (SubArea de " . $nombreAreaPadre . ")";
        }
        $area->nombre = $nombre;
        $area->indice = $nombreNormalizado;
    }
}

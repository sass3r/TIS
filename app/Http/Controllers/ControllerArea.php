<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Area;
use Log;
use Input;

class ControllerArea extends Controller
{
    public function obtenerAreas()
    {
        $areas = Area::all();
        return Response::json($areas,200);
    }

    public function crear(Request $solicitud)
    {
        Log::info("creando area");
        $area = new Area;
        $nombre = $solicitud->nombre;
        $nombreNormalizado = $this->normaliza($nombre);
        $descripcion = $solicitud->descripcion;
        $subarea = $solicitud->subarea_id;
        $area->nombre = $nombre;
        $area->descripcion = $descripcion;
        $area->indice = $nombreNormalizado;
        if($subarea != null)
            $area->subarea_id = $subarea;
        $area->save();
        return Response::json(array("titulo"=>"Correcto","mensaje" => "Area registrada satisfactoriamente"));
    }

    public function buscar($terminoBusqueda)
    {
        $terminoBusqueda = $this->normaliza($terminoBusqueda);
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

    public function importarExcel(Request $solicitud)
    {
		$mensaje = Array();
		if ($solicitud->hasFile('excel'))
		{
			$archivo = $solicitud->file('excel');
			if($archivo->isValid())
			{
				Log::info("archivo valido: " .$archivo);
				$validacionTipoArchivo = $this->validarTipoArchivo($archivo);
				if($validacionTipoArchivo)
				{
					Log::info("Archivo correcto: ".$validacionTipoArchivo);
					$archivoExcel = $solicitud->excel;
					\Excel::load($archivoExcel,function($lector) use (&$mensaje)
					{
						$hojaExcel = $lector->get();
						$validacionExcelAreas = $this->validarExcelAreas($hojaExcel);
                        if($validacionExcelAreas)
                        {
                            $this->procesarDatosExcel($hojaExcel,$mensaje);
                        }
                        else
                        {
                            Log::info("Archivo incorrecto");
                            $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo Excel enviado no corresponde a Areas");
                        }
					});
				}
				else
				{
					Log::info("Archivo incorrecto");
                    $mensaje = array("titulo"=>"Error","mensaje"=>"El formato del archivo enviado debe ser Excel");
				}

            }
            else
                $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no es valido");
		}
		else
		{
		    $mensaje = array("titulo"=>"Error","mensaje"=>"No se envio el archivo");
		}
		return Response::json($mensaje,200);
    }

    private function validarExcelAreas($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;
        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            Log::info("array size: ".$arraySize);
            if($arraySize >= 4)
            {
                $columnas = array_keys($arrayFila);
                $codigo = $columnas['0'];
                $nombre = $columnas['1'];
                $descripcion = $columnas['2'];
                $subarea = $columnas['3'];
                if( $codigo == "codigo" && $nombre == "nombre" && $descripcion == "descripcion" && $subarea == "codigo_subarea")
                    $respuesta = true;
            }
        }
        return $respuesta;
    }

    private function validarTipoArchivo($archivo)
    {
        $respuesta = false;
        $tipoArchivo = $archivo->getClientMimeType();
        if($tipoArchivo == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")
            $respuesta = true;
        return $respuesta;
    }

    private function procesarDatosExcel($hojaExcel,&$mensaje)
    {
			Log::info("Iniciando importacion area");
            $areasPendientes = Array();
            $repetidos = Array();
            foreach($hojaExcel as $fila)
            {
                $codigoArea = $fila->codigo;
                $nombre = trim($fila->nombre);
                $nombreNormalizado = $this->normaliza($nombre);
                if(!$this->existeIdArea($codigoArea) && !$this->existeArea($fila))
                {
                    $area = new Area;
                    Log::info("codigo area " . $codigoArea);
                    $idActual = $area->idActual();
                    Log::info("id actual sequence " . $idActual);
                    if($codigoArea != $idActual)
                    {
                        $idActual = $area->modificarId($codigoArea);
                        Log::info("modificarId " . $idActual);
                    }
                    $descripcion = $fila->descripcion;
                    $subAreaId = intval($fila->codigo_subarea);
                    $this->identificarArea($area,$fila);
                    $area->descripcion = $descripcion;
                    Log::info("subarea_id " . $subAreaId);
                    $this->relacionarSubArea($area,$fila,$areasPendientes);
                    $area->save();
                }
                else
                {
                    $repetido = "area existente id: " .$codigoArea ." nombre: " .$nombreNormalizado;
                    Log::info($repetido);
                    array_push($repetidos,array("repetido"=>$repetido));
                }
            }
            $this->relacionarSubAreasPendientes($areasPendientes);
		    $mensaje = array("titulo"=>"Correcto","mensaje"=>"Proceso Completado","repetidos"=>$repetidos);
    }

    private function relacionarSubAreasPendientes(&$areasPendientes)
    {
        Log::info("relacionando subareas pendientes");
        foreach($areasPendientes as $pendiente)
        {
            $area_id = $pendiente['id'];
            $subarea_id = intval($pendiente['subarea_id']);
            $fila = $pendiente['fila'];
            $area = Area::find($area_id);
            Log::info("Actualizando " . $area->nombre . " id " . $area->id);
            Log::info("Relacionando subarea_id " . $subarea_id  );
            $area->update([
                'subarea_id' => $subarea_id
            ]);
            $this->identificarArea($area,$fila);
            $actualizacion = Array();
            array_push($actualizacion,array(
                'nombre' => $area->nombre,
                'indice' => $area->indice,
            ));
            $area->update($actualizacion);
        }
        Log::info("importacion terminada");
    }

    private function relacionarSubArea($area,$fila,&$areasPendientes)
    {
        $idActual = $area->idActual();
        $subAreaId = intval($fila->codigo_subarea);
        if($subAreaId != 0)
        {
            if($subAreaId < $idActual)
            {
                Log::info("subarea menor relacionar");
                $area->subarea_id = $subAreaId;
            }

            if($subAreaId > $idActual)
            {
                Log::info("subarea mayor pendiente");
                array_push($areasPendientes,array(
                    'id' => $idActual,
                    'subarea_id' => $subAreaId,
                    'fila' => $fila
                ));
            }

            if($subAreaId == $idActual)
            {
                Log::info("Exception bucle encontrado: " .$idActual);
            }

        }
    }

    private function existeIdArea($id)
    {
        $respuesta = false;
        $area = Area::where('id',$id)->first();
        if($area != null)
            $respuesta = true;
        return $respuesta;
    }

    private function existeArea($nuevaArea)
    {
        $respuesta = false;
        $nombre = trim($nuevaArea->nombre);
        $nombreNormalizado = $this->normaliza($nombre);
        $area = Area::where('indice',$nombreNormalizado)->first();
        if($area != null){
            $subAreaId = $area->codigo_subarea;
            $nuevaSubAreaId = $nuevaArea->codigo_subarea;
            if($subAreaId == $nuevaSubAreaId)
                $respuesta = true;
        }
        return $respuesta;
    }

    private function identificarArea($area,$fila)
    {
        $nombre = trim($fila->nombre);
        $nombreNormalizado = $this->normaliza($nombre);
		$codigo = $fila->codigo;
        $subAreaId = intval($fila->codigo_subarea);
        if($subAreaId != 0)
        {
            $areaPadre = Area::where('id',$subAreaId)->first();
            $nombreAreaPadre = "";
            $indiceAreaPadre = "";
            if($areaPadre != null)
            {
                $nombreAreaPadre = $areaPadre->nombre;
                $indiceAreaPadre = $this->normaliza($nombreAreaPadre);
            }
            $nombre = $nombre . " (SubArea de " . $nombreAreaPadre . ")";
            //$nombreNormalizado = $nombreNormalizado . " subarea de " . $indiceAreaPadre;
            $nombreNormalizado = $nombreNormalizado . " " . $codigo;
        }
        $area->nombre = $nombre;
        $area->indice = $nombreNormalizado;
    }

    public function normaliza($cadena)
    {
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
}

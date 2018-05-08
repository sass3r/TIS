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
		$mensaje = Array();
        $nombre = $solicitud->nombre;
        $nombreNormalizado = $this->normaliza($nombre);
        if(!$this->existeAreaRepetida($nombreNormalizado)){
            $descripcion = $solicitud->descripcion;
            $areaId = $solicitud->area_id;
            Log::info("creando area");
			Log::info("area_id" .$areaId);
            $area = new Area;
            $area->nombre = $nombre;
            $area->descripcion = $descripcion;
            $area->indice = $nombreNormalizado;
            if($areaId != null){
				Log::info("area_id" .$areaId);
                $area->area_id = $areaId;
			}
            $area->save();
            $mensaje = array("titulo"=>"Correcto","mensaje" => "Area registrada satisfactoriamente");
        }
        else
            $mensaje = array("titulo"=>"Error","mensaje" => "La area especificada ya existe en la base de datos");
        return Response::json($mensaje);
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
                            Log::info("Archivo no corresponde a areas");
                            $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo Excel enviado no corresponde a Areas <br/> Por favor, inténtelo de nuevo");
                        }
					});
				}
				else
				{
					Log::info("Archivo incorrecto");
                    $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no corresponde al formato Excel <br/> Por favor, inténtelo de nuevo");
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
                if( $codigo == "codigo" && $nombre == "nombre" && $descripcion == "descripcion" && $subarea == "cod_are")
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
        {
            $respuesta = true;
        }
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
                if(!$this->existeIdArea($codigoArea))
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
                    $areaId = intval($fila->cod_are);
                    $this->identificarArea($area,$fila);
                    $area->descripcion = $descripcion;
                    Log::info("area_id " . $areaId);
                    $this->relacionarSubArea($area,$fila,$areasPendientes);
                    $area->save();
                }
                else
                {
                    $repetido = "area existente id: " .$codigoArea ." nombre: " .$nombre;
                    Log::info($repetido);
                    array_push($repetidos,array("repetido"=>$repetido));
                }
            }
            $this->relacionarSubAreasPendientes($areasPendientes);
		    $mensaje = array("titulo"=>"Correcto","mensaje"=>"Proceso Completado <br/> Migración exitosa","repetidos"=>$repetidos);
    }

    private function relacionarSubAreasPendientes(&$areasPendientes)
    {
        Log::info("relacionando subareas pendientes");
        foreach($areasPendientes as $pendiente)
        {
            $idArea = $pendiente['id'];
            $area_id = intval($pendiente['cod_are']);
            $fila = $pendiente['fila'];
            $area = Area::find($idArea);
            Log::info("Actualizando " . $area->nombre . " id " . $area->id);
            Log::info("Relacionando area_id " . $area_id  );
            $area->update([
                'area_id' => $area_id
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
        $areaId = intval($fila->cod_are);
        if($areaId != 0)
        {
            if($areaId < $idActual)
            {
                Log::info("area menor relacionar");
                $area->area_id = $areaId;
            }

            if($areaId > $idActual)
            {
                Log::info("area mayor pendiente");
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
            $areaId = $area->cod_are;
            $nuevaAreaId = $nuevaArea->cod_are;
            if($areaId == $nuevaAreaId)
                $respuesta = true;
        }
        return $respuesta;
    }

    private function existeAreaRepetida($nombreNormalizado)
    {
        $respuesta = false;
        $area = Area::where('indice',$nombreNormalizado)->first();
        if($area != null)
            $respuesta = true;
        return $respuesta;
    }

    private function identificarArea($area,$fila)
    {
        $nombre = trim($fila->nombre);
        $nombreNormalizado = $this->normaliza($nombre);
		    $codigo = $fila->codigo;
        $areaId = intval($fila->cod_are);
        if($areaId != 0)
        {
            $areaPadre = Area::where('id',$areaId)->first();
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

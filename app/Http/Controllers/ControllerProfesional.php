<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\Titulo;
use Log;

class ControllerProfesional extends Controller
{
    public function obtenerProfesionales()
    {
        $profesionales = Profesional::all();
        return Response::json($profesionales,200);
    }

    public function crear(Request $request)
    {
        $codigo_sis = $request->codigo_sis;
        $ci = $request->ci;
        $nombre = $request->nombre;
        $apellido_paterno = $request->apellido_paterno;
        $apellido_materno = $request->apellido_materno;
        $index = $nombre . " " . $apellido_paterno . " " . $apellido_materno;
        $index = $this->normaliza($index);
        $carga_horaria = $request->carga_horaria;
        $nombre_cuenta = $request->nombre_cuenta;
        $telefono = $request->telefono;
        $direccion = $request->direccion;
        $email = $request->email;
        $fotografia = $request->fotografia;
        $docente = $request->docente;
        $estado = 'Habilitado';
        $titulo = new Titulo;
        $profesional = new Profesional;
        $profesional->codigo_sis = $codigo_sis;
        $profesional->ci = $ci;
        $profesional->nombre = $nombre;
        $profesional->apellido_paterno = $apellido_paterno;
        $profesional->apellido_materno = $apellido_materno;
        $profesional->index = $index;
        $profesional->carga_horaria = $carga_horaria;
        $profesional->nombre_cuenta = $nombre_cuenta;
        $profesional->telefono = $telefono;
        $profesional->direccion = $direccion;
        $profesional->email = $email;
        $profesional->fotografia = $fotografia;
        $profesional->docente = $docente;
        $profesional->estado = $estado;
        $profesional->save();
        //$titulo->profesional_id = $profesional->id;
        //$titulo->grado_academico = $grado_academico;
        //$titulo->save();
        return "Profesional registrado satisfactoriamente";
    }

    public function buscar($terminoBusqueda)
    {
        $terminoBusqueda = $this->normaliza($terminoBusqueda);
        $primerTermino = $terminoBusqueda.'%';
        $segundoTermino = '%'.$terminoBusqueda.'%';
        $tercerTermino = '%'.$terminoBusqueda;
        $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
        $profesionalesEncontrados = Profesional::where(function($consulta) use ($terminosClave) {
            foreach($terminosClave as $terminoClave)
            {
                $consulta->orWhere('indice','like',$terminoClave);
            }
        });
        $profesionalesPaginados = $profesionalesEncontrados->paginate(10);
        return Response::json($profesionalesPaginados,200);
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
						$validacionExcelProfesional = $this->validarExcelProfesional($hojaExcel);
                        if($validacionExcelProfesional)
                        {
                            $this->procesarDatosExcel($hojaExcel,$mensaje);
                        }
                        else
                        {
                            Log::info("Archivo incorrecto");
                            $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo Excel enviado no corresponde a Profesionales");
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

    private function validarExcelProfesional($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;
        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            Log::info("array size: ".$arraySize);
            if($arraySize >= 13)
            {
                $columnas = array_keys($arrayFila);
                $nombre = $columnas['0'];
                $apellidoPaterno = $columnas['1'];
                $apellidoMaterno = $columnas['2'];
                $correo = $columnas['3'];
                $tituloDocente = $columnas['4'];
                $cargaHoraria = $columnas['5'];
                $nombreCuenta = $columnas['6'];
                $telefono = $columnas['7'];
                $direccion = $columnas['8'];
                $perfil = $columnas['9'];
                $contrasena = $columnas['10'];
                $ci = $columnas['11'];
                $codSis = $columnas['12'];
                if( $nombre == "nombre" && $apellidoPaterno == "apellido_paterno" && $apellidoMaterno == "apellido_materno" && $correo == "correo" && $tituloDocente == "titulo_docente" && $cargaHoraria == "carga_horaria" && $nombreCuenta == "nombre_cuenta" && $telefono == "telefono" && $direccion == "direccion" && $perfil == "perfil" && $contrasena == "contrasena_cuenta" && $ci == "ci" && $codSis == "cod_sis" )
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

    public function procesarDatosExcel($hojaExcel,&$mensaje)
    {
		Log::info("Iniciando importacion profesionales");
        $repetidos = Array();
        foreach($hojaExcel as $fila) 
        {
            $nombre = $fila->nombre;
            $apellido_paterno = $fila->apellido_paterno;
            $nombre_normal = $this->normaliza($nombre);
            $apellido_normal = $this->normaliza($apellido_paterno);
            $indice = $nombre_normal . " " . $apellido_normal;
            if(!$this->existeIndiceProfesional($indice))
            {
                $profesional = new Profesional;
                $titulo = new Titulo;
                $profesional->nombre = $nombre;
                $profesional->indice = $indice;
                $profesional->apellido_paterno = $apellido_paterno;
                $profesional->apellido_materno = $fila->apellido_materno;
                $profesional->email = $fila->correo;
                $profesional->carga_horaria = $fila->carga_horaria;
                $profesional->nombre_cuenta = $fila->nombre_cuenta;
                $profesional->telefono = $fila->telefono;
                $profesional->direccion = $fila->direccion;
                $profesional->fotografia = $fila->perfil ;
                //$profesional->contrasenia = $fila->contrasena_cuenta;
                $profesional->ci = $fila->ci;
                $profesional->codigo_sis = $fila->cod_sis;
                $profesional->docente = True;
                $profesional->estado = 'Habilitado';
                $profesional->save();
                $titulo->profesional_id = $profesional->id;
                $titulo->grado_academico = $fila->titulo_docente ;
                $titulo->save();
            }
            else
            {
                $repetido = "profesional existente indice: " .$indice;
                array_push($repetidos,array("repetido"=>$repetido));
                Log::info($repetido);
            
            }
        }
		$mensaje = array("titulo"=>"Correcto","mensaje"=>"Proceso Completado","repetidos"=>$repetidos);
    }

    private function existeIndiceProfesional($indice)
    {
        $respuesta = false;
        $profesional = Profesional::where('indice',$indice)->first();
        if($profesional != null)
            $respuesta = true;
        return $respuesta;
    }

    public function normaliza ($cadena){
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
}

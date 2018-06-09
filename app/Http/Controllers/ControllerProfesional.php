<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\RowCollection;
use Maatwebsite\Excel\Collections\SheetCollection;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ControllerTitulo;
use App\Http\Controllers\ControllerTutor;
use App\Profesional;
use App\Titulo;
use App\PerfilProyecto;
use App\AsignaTribunal;
use Log;

class ControllerProfesional extends Controller
{
    public function obtenerProfesionales()
    {
        $profesionales = Profesional::all();
        return Response::json($profesionales,200);
    }

/******************************************************************/
    public function registrar(Request $requiere){
        $mensaje = Array();
        $nombre = $requiere->nomProf." ".$requiere->apellido_paterno." ".$requiere->apellido_materno;
        $normalice = $this->normaliza($nombre);
        $profesional = Profesional::where('indice',$normalice)->get()->toArray();
        // dd($profesional);
        if($profesional == []){
            //$mensaje = array("titulo"=>"mensaje","mensaje"=>"El profesional no esta registrado");
            $mensaje = $this->registracion($requiere);
        }
        else{
          $mensaje = array("titulo"=>"mensaje","mensaje"=>"El profesional ya esta registrado");
        }
        return Response::json($mensaje,200);
    }
/*******************************************************************/
public function registracion(Request $request)
{
    // dd($request->titulo);
    //$codigo_sis = $request->nomProf;
    //problema al resivir este campo titulo llega null
    $titulo = $this->gradoAcademico($request);
    $profesioal->titulo_id = $titulo;

    $profesional= new Profesional;
    $nombre = $request->nomProf;
    $apellido_paterno = $request->apellido_paterno;
    $apellido_materno = $request->apellido_materno;
    $ci = $request->ci;
    $telefono = $request->phone;
    $index = $nombre . " " . $apellido_paterno . " " . $apellido_materno;
    $index = $this->normaliza($index);
    $carga_horaria = 0;
    $nombre_cuenta = $request->nombre_cuenta;
    $direccion = $request->direccion;
    $email = $request->email;
    $fotografia = $request->fotografia;
    $docente = $request->docente;
    $estado = true ;
    $profesional->ci = $ci;
    $profesional->nombre = $this->normaliza($nombre);
    $profesional->apellido_paterno =$this->normaliza($apellido_paterno);
    $profesional->apellido_materno = $this->normaliza($apellido_materno);
    $index = $profesional->nombre ." ". $profesional->apellido_paterno ." ".$profesional->apellido_materno;
    $profesional->indice = $index;
    $profesional->telefono = $telefono;
    $profesional->direccion = $direccion;
    $profesional->email = $email;
    $profesional->fotografia = $fotografia;
    $profesional->estado = $estado;

    $profesional->save();
    //$titulo->profesional_id = $profesional->id;
    //$titulo->grado_academico = $grado_academico;
    //$titulo->save();
    return array("titulo"=>"Exito","mensaje"=>"Profesional registrado satisfactoriamente");
}

private function gradoAcademico(Request $request){
   $gradoAcademico = Titulo::where('titulo',$request->titulo)->get(['id']);
   return $gradoAcademico;
}



/******************************************************************/
    public function crear($request)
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
        return array("titulo"=>"mensjae","mensaje"=>"Profesional registrado satisfactoriamente");
    }

    /******************************************************************/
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
/******************************************************************/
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
                        $excel = $lector->get();
						$validacionExcel = $this->validarExcel($excel);
                        if($validacionExcel)
                        {
                            $hojaTitulo = $excel['0'];
                            $hojaDocente = $excel['1'];
                            $hojaTutor = $excel['2'];
                              $controllerTitulo = new ControllerTitulo;
                            $controllerTutor = new ControllerTutor;
                            $controllerTitulo->procesarDatosExcel($hojaTitulo,$mensaje);
                            $controllerTutor->procesarDatosExcel($hojaTutor,$mensaje);
                            $this->procesarDatosExcel($hojaDocente,$mensaje);
                        }
                        else
                        {
                            Log::info("Archivo incorrecto");
                            $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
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

    private function validarExcel($excel)
    {
      $res = false;
      $tipo = $excel instanceof SheetCollection;
      if($tipo)
      {
        $data = $excel->toArray();
        if(count($data)==3)
        {
          $hojaTitulo = $excel['0'];
          $hojaDocente = $excel['1'];
          $hojaTutor = $excel['2'];
          $hojaTituloNom = $hojaTitulo->getTitle();
          $hojaDocenteNom = $hojaDocente->getTitle();
          $hojaTutorNom = $hojaTutor->getTitle();
          if($hojaTituloNom == 'titulo' && $hojaDocenteNom == 'docente' && $hojaTutorNom == 'responsable')
          {
            $res = true;
          }
        }
      }
      return $res;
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
                $codigo = $columnas['0'];
                $nombre = $columnas['1'];
                $apellidoPaterno = $columnas['2'];
                $apellidoMaterno = $columnas['3'];
                $perfil = $columnas['4'];
                $telefono = $columnas['5'];
                $direccion = $columnas['6'];
                $correo = $columnas['7'];
                $ci = $columnas['8'];
                $dirFoto = $columnas['9'];
                $codigoTitulo = $columnas['10'];
                $codigoTipo = $columnas['11'];
                $codigoCuenta = $columnas['12'];
                if( $codigo == "codigo" && $nombre == "nombre" && $apellidoPaterno == "ape_pat" && $apellidoMaterno == "ape_mat" && $perfil == "perfil" && $telefono == "telefono" && $direccion == "direccion" && $correo == "correo" && $ci == "ci" && $dirFoto == "dir_fot" && $codigoTitulo == "cod_tit" && $codigoTipo == "cod_tip" && $codigoCuenta == "cod_cue" )
                    $respuesta = true;
            }
        }
        return $respuesta;
    }

    private function validarTipoArchivo($archivo)
    {
        $respuesta = false;
        $tipoArchivo = $archivo->getMimeType();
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
            $codigo = $fila->codigo;
            $nombre = $fila->nombre;
            $apellidoPaterno = $fila->ape_pat;
            $apellidoMaterno = $fila->ape_mat;
            $nombreNormal = $this->normaliza($nombre);
            $apellidoPatNormal = $this->normaliza($apellidoPaterno);
            $apellidoMatNormal = $this->normaliza($apellidoMaterno);
            $indice = $nombreNormal . " " . $apellidoPatNormal . " " . $apellidoMatNormal;
            $correo = $fila->correo;
            $telefono = $fila->telefono;
            $direccion = $fila->direccion;
            $perfil = $fila->perfil;
            $ci = $fila->ci;
            $codigoTitulo = $fila->cod_tit;
            if(!$this->existeIdProfesional($codigo))
            {
                $profesional = new Profesional;
                $profesional->id = $codigo;
                $profesional->nombre = $nombre;
                $profesional->indice = $indice;
                $profesional->apellido_paterno = $apellidoPaterno;
                $profesional->apellido_materno = $apellidoMaterno;
                $profesional->email = $correo;
                $profesional->telefono = $telefono;
                $profesional->direccion = $direccion;
                $profesional->ci = $ci;
                $profesional->estado = true;
                $profesional->titulo_id = $codigoTitulo;
                $profesional->save();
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

    private function existeIdProfesional($codigo)
    {
        $respuesta = false;
        $profesional = Profesional::where('id',$codigo)->first();
        if($profesional != null)
            $respuesta = true;
        return $respuesta;
    }

    public function normaliza ($cadena)
    {
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }

    public function proyectosDeprofesional($profesional)
    {
      $mensaje = Array();
      //solucionar problema entidad no coresponde a lo que quieres
      $idProyectos = AsignaTribunal::where('profesional_id',$profesional)->get()->toArray();
      //$idProyectos = [1,2,3];
      if($idProyectos == [])
      {
        $mensaje = array("mensaje"=>'el profesional no tiene proyectos asignados');
      }
      else{
        $proyectos = PerfilProyecto::whereIn('id',$idProyectos)
        ->where('estado',false)->get();
        dd($proyectos);
      }
      //return view('noEcho',compact($proyectos,$otrasVariables);
      //return $proyectos;
    }

}

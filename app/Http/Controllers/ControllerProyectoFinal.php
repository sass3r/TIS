<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ControllerAreaProyecto;
use App\Http\Controllers\ControllerProyectoTutor;
use App\Http\Controllers\ControllerProyectoEstudiante;
use App\Http\Controllers\ControllerEstudiante;

//use App\Http\Controllers\ControllerExceptuarTutor;

use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\SheetCollection;
use Maatwebsite\Excel\Collections\RowCollection;

use App\PerfilProyecto;
use App\AsignaTribunal;
use App\ProyectoEstudiante;
use App\Carrera;
use App\Modalidad;
use App\Estudiante;
use App\ObjetivoEspecifico;
use App\AsignaTutor;
use App\Profesional;
use App\Area;

use App\Tutor;
use App\ExceptuarTutor;
use App\ProyectoTutor;

use DB;
use Log;
use Response;

class ControllerProyectoFinal extends Controller
{

    public function importarExcelCarrera(Request $request)
    {
        set_time_limit(300);
        $mensaje =Array();
        if($request->hasFile('excel'))
        {
          $archivo = $request->file('excel');
          if($archivo->isValid())
          {
            $validarTipoArchivo = $this->validarTipoArchivo($archivo);
            if($validarTipoArchivo)
            {
              Log::info("Iniciando importacion proyecto");
              \Excel::load($request->excel,function($reader) use (&$mensaje)
              {
                  $excel = $reader->get();
                  $validacionExcel = $this->validarExcel($excel);
                  if($validacionExcel)
                  {
                      $excel_proyecto = $excel['2'];
                      $excel_estudiante = $excel['3'];

                      $estudiante = new ControllerEstudiante;
                      $estudiante->procesarEstudiante($excel_estudiante);

                      $validacionExcelProyectos = $this->validarExcelProyecto($excel_proyecto);
                      if($validacionExcelProyectos)
                      {
                         $this->migrar($excel_proyecto,$mensaje);
                      }
                      else
                      {
                          Log::info("Archivo no corresponde a proyectos");
                          $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
                      }
                      $excelAreaProyecto = $excel['4'];
                      $excelProyectoTutor = $excel['5'];
                      $excelProyectoEstudiante = $excel['6'];
                      $areaProyecto = new ControllerAreaProyecto;
                      $proyectoTutor = new ControllerProyectoTutor;
                      $proyectoEstudiante = new ControllerProyectoEstudiante;
                      $areaProyecto->procesarAreaProyecto($excelAreaProyecto);
                      $proyectoTutor->procesarProyectoTutor($excelProyectoTutor);
                      $proyectoEstudiante->procesarProyectoEstudiante($excelProyectoEstudiante);
                      $this->relacionarProfesionalTutor();
                  }
                  else
                  {
                      Log::info("Archivo no corresponde a proyectos");
                      $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
                  }
              });
            }
            else
    				{
    					Log::info("Archivo incorrecto");
              $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no corresponde al formato Excel");
    				}
          }
          else{
              $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo enviado no es valido");
          }
        }
        else{
          $mensaje = array("titulo"=>"Error","mensaje"=>"No se envio el archivo");
        }
        return Response::json($mensaje);
    }

    private function validarExcelProyecto($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;

        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            Log::info("array size: ".$arraySize);
            if($arraySize >= 14)
            {
                $columnas = array_keys($arrayFila);
                $columna01 = ($columnas['0'] == "codigo" && $columnas['1'] == "codigo_tesis") ? true : false;
                //$codigo_proyecto = ($columnas['1'] == "") ? true : false;
                $columna23 = ($columnas['2'] == "nombre" && $columnas['3'] == "descripcion") ? true : false;
                //$descripcion = ($columnas['3'] == "") ? true : false;
                $columna46 = ($columnas['4'] == "estado" && $columnas['6'] == "cod_ges_fec") ? true : false;
                // $codigo_gestion_ini_proyecto = ($columnas['5'] == "") ? true : false;
                $columna78 = ($columnas['7'] == "cod_ges_per_ini" && $columnas['8'] == "cod_ges_per_fin") ? true : false;
                // $cod_ges_fec = ($columnas['7'] == "") ? true : false;
                $columna910 = ($columnas['9'] == "fecha_registro" && $columnas['10'] == "cod_mod") ? true : false;
                // $cod_mod = ($columnas['9'] == "") ? true : false;
                $columna1112 = ($columnas['11'] == "cod_emp" && $columnas['12'] == "cod_are_emp") ? true : false;
                // $fecha_registro = ($columnas['11'] == "") ? true : false;
                $columna1314 = ($columnas['13'] == "objetivo_gral") ? true : false;
                // $objetivo_general = ($columnas['13'] == "") ? true : false;
                $res = ($columna01 && $columna23 && $columna46 && $columna78 && $columna910 && $columna1112 && $columna1314);
                // dd($res);
                if($res)
                {
                  $respuesta = true;
                }
            }
        }
        return $respuesta;
    }

    private function validarExcel($excel)
    {
      $res = false;
      $tipo = $excel instanceof SheetCollection;
      if($tipo)
      {
        $data = $excel->toArray();
        if(count($data)==7)
        {
          $hojaModalidad = $excel['0'];
          $hojaGestionPer = $excel['1'];
          $hojaTesis = $excel['2'];
          $hojaEstudiante = $excel['3'];
          $hojaAreaTesis = $excel['4'];
          $hojaTesisResponsable = $excel['5'];
          $hojaEstudianteTesis = $excel['6'];
          $verificacionModalidad = ($hojaModalidad->getTitle() == "modalidad") ? true : false;
          $verificacionGestionPer = ($hojaGestionPer->getTitle() == "gestion_per") ? true : false;
          $verificacionTesis = ($hojaTesis->getTitle() == "tesis") ? true : false;
          $verificacionEstudiante = ($hojaEstudiante->getTitle() == "estudiante") ? true : false;
          $verificacionAreaTesis = ($hojaAreaTesis->getTitle() == "are_tes") ? true : false;
          $verificacionTesisResponsable = ($hojaTesisResponsable->getTitle() == "tes_res") ? true : false;
          $verificacionEstudianteTesis = ($hojaEstudianteTesis->getTitle() == "est_tes") ? true : false;
          if($verificacionModalidad && $verificacionGestionPer && $verificacionTesis && $verificacionEstudiante && $verificacionAreaTesis && $verificacionTesisResponsable && $verificacionEstudianteTesis)
          {
            $res = true;
          }
        }
      }
      return $res;
    }

    private function validarTipoArchivo($archivo)
    {
      $respuesta = false;
      $tipoArchivo = $archivo->getMimeType();
      if($tipoArchivo == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")
      {
          $respuesta = true;
      }
      return $respuesta;
    }

    public function migrar($excel,&$mensaje)
    {
          $repetidos = array();
          foreach ($excel as $lista)
          {
              if($lista->nombre != NULL)
              {
                $existe = $this->existe($lista);

                if($existe == false){
                  $this->insertarproyecto($lista);
                }
                else{
                  $cadena = "Repetido  :".$lista->codigo_tesis."  ".$lista->nombre;
                  array_push($repetidos, array('repetido'=>$cadena));
                }
              }
              else{
                break;
              }
         }
         $mensaje = array('titulo'=>"Correcto",'mensaje'=>"Proceso Completado", 'repetidos'=>$repetidos);
         //return $mensaje;
    }
    public function insertarproyecto($lista){
      $proyecto = new PerfilProyecto;
      $proyecto->id = $lista->codigo;
      $proyecto->codigo_proyecto = $lista->codigo_tesis;
      $proyecto->titulo = $lista->nombre;
      $nombreNormalizado = $this->normaliza($proyecto->titulo);
      $proyecto->indice = $nombreNormalizado;
      $proyecto->descripcion = $lista->descripcion;
      $proyecto->estado = $lista->estado;
      $proyecto->terminado = false;
      $proyecto->codigo_gestion_ini_proyecto = $lista->cod_ges_per_ini;
      $proyecto->codigo_gestion_fin_proyecto = $lista->cod_ges_per_fin;
      $proyecto->cod_ges_fec = $lista->cod_ges_fec;// codigo de la fecha

      $proyecto->fecha_registro = $lista->fecha_registro;
      $proyecto->cod_mod = $lista->cod_mod;
      $proyecto->cod_emp = $lista->cod_emp;
      $proyecto->fecha_registro = $lista->fecha_registro;
      $proyecto->area_emp = $lista->cod_are_emp;
      $proyecto->objetivo_general = $lista->objetivo_gral;
      $proyecto->save();
      //return $mensaje;
    }

    public function existe($lista){
        $respuesta = false;
        $existe = PerfilProyecto::where("titulo",'=',$lista->nombre)
                                ->where('id','=',$lista->codigo)
                                ->get()->last();
        if($existe != NULL)
        {
          $respuesta = true;
        }
        return $respuesta;
    }

    public function existeProyecto($id){
        $respuesta = false;
        $existe = PerfilProyecto::where('id',$id)->get()->last();
        if($existe != NULL)
        {
          $respuesta = true;
        }
        return $respuesta;
    }

    public function relacionarProfesionalTutor()
    {
       $profesionales = Profesional::all();
       $tutores = Tutor::all();
       foreach($tutores as $tutor)
       {
         Log::info("Tutor: " . $tutor->nombre . $tutor->apellido_paterno . $tutor->apellido_materno);
         $nombre = trim($tutor->nombre);
         $nombre = $this->normaliza($nombre);
         $nombres = $this->splitCadena($nombre);
         $tutorPrimerNombre = $nombres[0];
         $tutorSegundoNombre = "";
         $numeroNomTutor = count($nombres);
         if($numeroNomTutor>1)
           $tutorSegundoNombre = $nombres[1];
         $apellidoPaterno = trim($tutor->apellido_paterno);
         $apellidoPaterno = $this->normaliza($apellidoPaterno);
         $apellidoPaterno = $this->quitarEspacioPunto($apellidoPaterno);

         $apellidoMaterno = trim($tutor->apellido_materno);
         $apellidoMaterno = $this->normaliza($apellidoMaterno);
         $apellidoMaterno = $this->quitarEspacioPunto($apellidoMaterno);
         $profEncontrado = false;
         $profesionalEncontrado = null;
         $contador = 0;

         //$profesionalesEncontrados = Profesional::where('indice','like',$primerNombre.'%')->where('indice','like','%'.$apellidoPaterno.'%')->get();
         $profesionalesEncontrados = Profesional::where('indice','like','%'. $apellidoPaterno . ' ' . $apellidoMaterno)->orWhere('indice','like','%'. $apellidoPaterno . ' ' . $apellidoMaterno .'%')->get();
         $numeroProfesionalesEncontrados = count($profesionalesEncontrados);
         Log::info("Profesionales encontrados " . $numeroProfesionalesEncontrados);
         while(!$profEncontrado && $contador < $numeroProfesionalesEncontrados)
         {
           $encontrado = $profesionalesEncontrados[$contador];
           Log::info("Profesional: " . $encontrado->nombre . $encontrado->apellido_paterno . $encontrado->apellido_materno);
           $profNombre = trim($encontrado->nombre);
           $profNombre = $this->normaliza($profNombre);
           $profNombres = $this->splitCadena($profNombre);
           $profPrimerNombre = $profNombres[0];
           $profSegundoNombre = "";
           $numeroNomProf = count($profNombres);
           if($numeroNomProf>1)
               $profSegundoNombre = $profNombres[1];
           //$profesionalEncontrado = $encontrado;
           if(count($profesionalesEncontrados)!=0)
           {
               if($numeroNomTutor == $numeroNomProf)
               {
                   if($numeroNomTutor == 2)
                   {
                       $longitudSegundoNomTutor = strlen($tutorSegundoNombre);
                       $longitudSegundoNomProf = strlen($profSegundoNombre);
                       $verificacionPrimerNom = ($profPrimerNombre == $tutorPrimerNombre) ? true : false;
                       if($longitudSegundoNomTutor == $longitudSegundoNomProf)
                       {
                           $verificacionSegundoNom = ($profSegundoNombre == $tutorSegundoNombre) ? true : false;
                           Log::info("Caso longitud nombres iguales " . $verificacionPrimerNom . " " . $profPrimerNombre . " " . $profSegundoNombre . " " . $tutorPrimerNombre . " "  .$tutorSegundoNombre . " " .$verificacionSegundoNom );
                           if($verificacionPrimerNom && $verificacionSegundoNom)
                           {
                               $profEncontrado = true;
                               $profesionalEncontrado = $encontrado;
                           }
                           else
                           {
                               if($verificacionPrimerNom)
                               {
                                   $inicialProf = $profSegundoNombre{0};
                                   $inicialTutor = $tutorSegundoNombre{0};
                                   if($inicialProf == $inicialTutor)
                                   {
                                       $profEncontrado = true;
                                       $profesionalEncontrado = $encontrado;
                                   }

                               }

                           }
                       }
                       else
                       {
                           Log::info("Caso longitud segundo nombre diferente");
                           Log::info("Segundos nombres: " . $profSegundoNombre . " " . $tutorSegundoNombre);

                           $inicialProf = $profSegundoNombre{0};
                           $inicialTutor = $tutorSegundoNombre{0};
                           Log::info("iniciales : " . $inicialProf . " " . $inicialTutor);
                           if($inicialProf == $inicialTutor)
                           {
                               $profEncontrado = true;
                               $profesionalEncontrado = $encontrado;
                           }
                       }
                   }

                   if($numeroNomTutor == 1)
                   {
                       $verificacionPrimerNom = ($profPrimerNombre == $tutorPrimerNombre) ? true : false;
                       if($verificacionPrimerNom)
                       {
                           $profEncontrado = true;
                           $profesionalEncontrado = $encontrado;
                       }

                   }

               }
               else
               {
                   if($numeroNomTutor == 1 && $numeroNomProf == 2)
                   {
                       $verificacionPrimerNom = ($tutorPrimerNombre == $profPrimerNombre) ? true : false;
                       $verificacionSegundoNom = ($tutorPrimerNombre == $profSegundoNombre) ? true : false;
                       if($verificacionPrimerNom || $verificacionSegundoNom)
                       {
                           $profEncontrado = true;
                           $profesionalEncontrado = $encontrado;
                       }

                   }

                   if($numeroNomTutor == 2 && $numeroNomProf == 1)
                   {
                       $verificacionPrimerNom = ($profPrimerNombre == $tutorPrimerNombre) ? true : false;
                       $verificacionSegundoNom = ($profPrimerNombre == $tutorSegundoNombre) ? true : false;
                       if($verificacionPrimerNom || $verificacionSegundoNom)
                       {
                           $profEncontrado = true;
                           $profesionalEncontrado = $encontrado;
                       }
                       else
                       {
                         $nombreNuevo = $this->normaliza($tutorPrimerNombre . $tutorSegundoNombre);
                         if($nombreNuevo == $profPrimerNombre)
                         {
                             $profEncontrado = true;
                             $profesionalEncontrado = $encontrado;
                         }
                       }
                   }
               }
           }
           $contador++;
         }
         if($profesionalEncontrado != null)
         {
             Log::info("Profesional Encontrado: " . $profesionalEncontrado->nombre . $profesionalEncontrado->apellido_paterno . $profesionalEncontrado->apellido_materno);
             if(!$this->verificarRegistroExistente($tutor->id,$profesionalEncontrado->id))
             {
                 $exceptuarTutor = new ExceptuarTutor;
                 $exceptuarTutor->tutor_id = $tutor->id;
                 $exceptuarTutor->profesional_id = $profesionalEncontrado->id;
                 $exceptuarTutor->save();
             }
         }
       }
    }

    public function verificarRegistroExistente($idTutor,$idProf)
    {
        $respuesta = false;
        $registroEncontrado = ExceptuarTutor::where('tutor_id',$idTutor)->where('profesional_id',$idProf)->get()->first();
        if($registroEncontrado != null)
        {
            $respuesta = true;
        }
        return $respuesta;

    }

    public function splitCadena($cadena)
    {
      $nombres = explode(" ",$cadena);
      Log::info('Tamanio nombres' . count($nombres));
      $primerNombre = $nombres[0];
      $primerNombre = $this->quitarEspacioPunto($primerNombre);
      $nombres[0] = $primerNombre;
      if(count($nombres)>1)
      {
        $segundoNombre = $nombres[1];
        $segundoNombre = $this->quitarEspacioPunto($segundoNombre);
        $nombres[1] = $segundoNombre;
      }
      return $nombres;
    }

    public function quitarEspacioPunto($cadena)
    {
      $cadena = trim($cadena);
      $longitudCadena = strlen($cadena);
      if($this->char_at($cadena,($longitudCadena-1)) == '.')
      {
        $cadena = substr($cadena,0,$longitudCadena-1);
      }
      return $cadena;
    }

    public function char_at($cadena,$pos)
    {
      if(strlen($cadena)>0)
        return $cadena{$pos};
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

    public function mensaje($fecha,&$mensaje)
    {
        $rangoInicial ='';
        $rangoFinal   ='';
        $mes = $fecha['mon'];
        $dia = $fecha['mday'];
        if($dia < 10)
        {
          $dia = '0'.$fecha['wday'];
          if($mes <10)
          {
            $mes='0'.$fecha['mon'];
            $rangoInicio = $fecha['year'].'-'.$mes.'-'.$dia.' '.'00:00:00';
            $rangoFinal  = $fecha['year'].'-'.$mes.'-'.$dia.' '.'23:59:59';
          }
          else{
            $rangoInicio = $fecha['year'].'-'.$mes.'-'.$dia.' '.'00:00:00';
            $rangoFinal  = $fecha['year'].'-'.$mes.'-'.$dia.' '.'23:59:59';
          }
        }
        else
        {
          $rangoInicio = $fecha['year'].'-'.$fecha['mon'].'-'.$fecha['mday'].' '.'00:00:00';
          $rangoFinal  = $fecha['year'].'-'.$fecha['mon'].'-'.$fecha['mday'].' '.'23:59:59';
        }
        $mensaje = array("profesional"  => $this->mensajeProfesional($rangoInicio,$rangoFinal),
                 "asignar_tutor"=> $this->mensajeAsignaTutor($rangoInicio,$rangoFinal),
                 "carrera"      => $this->mensajeCarrera($rangoInicio,$rangoFinal),
                 "modalidad"    => $this->mensajeModalidad($rangoInicio,$rangoFinal),
                 "proyecto"     => $this->mensajeProyecto($rangoInicio,$rangoFinal),
                 "area"         => $this->mensajeArea($rangoInicio,$rangoFinal),
               );
        return $mensaje;
    }
    public function mensajeProfesional($rangoInicio,$rangoFinal)
    {
      $mensaje = "No se a modificado los Profesionales";
      $tamanio = Profesional::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
      if($tamanio != 0)
      {
          $mensaje = "Se modifico     :".$tamanio."      :Profesionales";
      }
      return $mensaje;
    }

    public function mensajeAsignaTutor($rangoInicio,$rangoFinal)
    {
      $mensaje = "No se a modificado las Asignacion de Tutor";
      $tamanio = AsignaTutor::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
      if($tamanio != 0)
      {
          $mensaje = "Se modifico    :".$tamanio."      :Asignacion de Tutor";
      }
      return $mensaje;
    }

    public function mensajeCarrera($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado las Carreras";
        $tamanio = Carrera::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
            $mensaje = "Se modifico    :".$tamanio."     : Carrera";
        }
        return $mensaje;
    }

    public function mensajeModalidad($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Modalidad";
        $tamanio = Modalidad::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico     :".$tamanio."       :Modalidad";
        }
        return $mensaje;
    }

    public function mensajeProyecto($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Proyecto";
        $tamanio = PerfilProyecto::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico  :".$tamanio."   :Proyecto";
        }
        return $mensaje;
    }

    public function mensajeArea($rangoInicio,$rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Area";
        $tamanio = Area::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico   :".$tamanio."   Area";
        }
        return $mensaje;
    }

    public function buscar($terminoBusqueda,$pagina)
    {
        $terminoBusqueda = $this->normaliza($terminoBusqueda);
        $primerTermino = $terminoBusqueda.'%';
        $segundoTermino = '%'.$terminoBusqueda.'%';
        $tercerTermino = '%'.$terminoBusqueda;
        $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
        $proyectosEncontrados = PerfilProyecto::where('terminado',false)// exceptua proyecto terminado
        ->where(function($consulta) use ($terminosClave) {
            foreach($terminosClave as $terminoClave)
            {
                $consulta->orWhere('indice','like',$terminoClave);
            }
        });
        Paginator::currentPageResolver(function() use ($pagina){
                return $pagina;

        });
        $proyectosPaginados = $proyectosEncontrados->paginate(15);
        return Response::json($proyectosPaginados,200);
    }

    public function buscarEstudiante($terminoBusqueda,$pagina)
    {
         $terminoBusqueda = $this->normaliza($terminoBusqueda);
         $primerTermino = $terminoBusqueda.'%';
         $segundoTermino = '%'.$terminoBusqueda.'%';
         $tercerTermino = '%'.$terminoBusqueda;
         $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
         $estudiantesEncontrados = Estudiante::where(function($consulta) use ($terminosClave) {
             foreach($terminosClave as $terminoClave)
             {
                 $consulta->orWhere('indice','like',$terminoClave);
             }
         });
         $estudiantesEncontrados = $estudiantesEncontrados->get(['id'])->toArray();
         $idProyectos = ProyectoEstudiante::whereIn('estudiante_id',$estudiantesEncontrados)->get(['proyecto_id'])->toArray();
         $proyectosEstudiante = PerfilProyecto::whereIn('id',$idProyectos)->get();
         //dd($proyectosEstudiante);
         $proyectosValidos = collect();
         foreach ($proyectosEstudiante as $proyecto)
         {

            $idProyecto = $proyecto->id;
            $tutores = ProyectoTutor::where('proyecto_id',$idProyecto)->get()->toArray();
            $estudiantes = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get()->toArray();
            $tribunales = AsignaTribunal::where('proyecto_id',$idProyecto)->where('renuncia',false)->get()->toArray();
            if($tutores != [] && $estudiantes != [] && count($tribunales)<4)
            {
                $proyectosValidos->push($proyecto); 
            } 
         }
         $tamResultados = $proyectosValidos->count();
         $resPorPagina = 15;
         $proyectosPaginados = $proyectosValidos->forPage($pagina,$resPorPagina);
         $resultados = array("numeroResultados"=>$resPorPagina,"totalResultados"=>$tamResultados,"proyectos"=>$proyectosPaginados);
         return Response::json($resultados,200);
    }
}

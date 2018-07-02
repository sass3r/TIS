<?php

namespace App\Http\Controllers;

use App\Servicios\ServicioAreaProyecto;
use App\Servicios\ServicioEstudiante;
use App\Servicios\ServicioExceptuarTutor;
use App\Servicios\ServicioProyectoEstudiante;
use App\Servicios\ServicioProyectoTutor;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Maatwebsite\Excel\Collections\CellCollection;
use Maatwebsite\Excel\Collections\SheetCollection;
use App\PerfilProyecto;
use App\AsignaTribunal;
use App\ProyectoEstudiante;
use App\Carrera;
use App\Modalidad;
use App\Estudiante;
use App\AsignaTutor;
use App\Profesional;
use App\Area;
use App\ExceptuarTutor;
use App\ProyectoTutor;
use asigna_areasSeeder;

use DB;
use Log;
use Response;

class ControllerProyectoFinal extends Controller
{
    protected $servicioEstudiante;
    protected $servicioAreaProyecto;
    protected $servicioProyectoTutor;
    protected $servicioProyectoEstudiante;
    protected $servicioExceptuarTutor;
    protected $seederAsignaAreas;

    public function __construct()
    {
        $this->servicioEstudiante = new ServicioEstudiante;
        $this->servicioAreaProyecto = new ServicioAreaProyecto;
        $this->servicioProyectoEstudiante = new ServicioProyectoEstudiante;
        $this->servicioProyectoTutor = new ServicioProyectoTutor;
        $this->servicioExceptuarTutor = new ServicioExceptuarTutor;
        $this->seederAsignaAreas = new asigna_areasSeeder;
    }

    /**
     * @param Request $solicitud
     * @return mixed
     */
    public function importarExcelCarrera(Request $solicitud)
    {
        set_time_limit(300);
        $mensaje = Array();
        if($solicitud->hasFile('excel'))
        {
          $archivo = $solicitud->file('excel');
          if($archivo->isValid())
          {
            $validarTipoArchivo = $this->validarTipoArchivo($archivo);
            if($validarTipoArchivo)
            {
              \Excel::load($solicitud->excel,function($lector) use (&$mensaje)
              {
                  $excel = $lector->get();
                  $validacionExcel = $this->validarExcel($excel);
                  if($validacionExcel)
                  {
                      $excel_proyecto = $excel['2'];
                      $excel_estudiante = $excel['3'];
                      $this->servicioEstudiante->procesarEstudiante($excel_estudiante);
                      $validacionExcelProyectos = $this->validarExcelProyecto($excel_proyecto);
                      if($validacionExcelProyectos)
                      {
                         $this->migrar($excel_proyecto,$mensaje);
                      }
                      else
                      {
                          $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
                      }
                      $excelAreaProyecto = $excel['4'];
                      $excelProyectoTutor = $excel['5'];
                      $excelProyectoEstudiante = $excel['6'];
                      $this->servicioAreaProyecto->procesarAreaProyecto($excelAreaProyecto);
                      $this->servicioProyectoTutor->procesarProyectoTutor($excelProyectoTutor);
                      $this->servicioProyectoEstudiante->procesarProyectoEstudiante($excelProyectoEstudiante);
                      $this->servicioExceptuarTutor->relacionarProfesionalTutor();
                      $this->seederAsignaAreas->run();
                  }
                  else
                  {
                      $mensaje = array("titulo"=>"Error","mensaje"=>"El archivo no corresponde a la categoría seleccionada");
                  }
              });
            }
            else
    				{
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

    /**
     * @param $hojaExcel
     * @return bool
     */
    private function validarExcelProyecto($hojaExcel)
    {
        $respuesta = false;
        $primeraFila = $hojaExcel['0'];
        $tipo = $primeraFila instanceof CellCollection;

        if($tipo)
        {
            $arrayFila = json_decode(json_encode($primeraFila),true);
            $arraySize = count($arrayFila);
            if($arraySize >= 14)
            {
                $columnas = array_keys($arrayFila);
                $columna01 = ($columnas['0'] == "codigo" && $columnas['1'] == "codigo_tesis") ? true : false;
                $columna23 = ($columnas['2'] == "nombre" && $columnas['3'] == "descripcion") ? true : false;
                $columna46 = ($columnas['4'] == "estado" && $columnas['6'] == "cod_ges_fec") ? true : false;
                $columna78 = ($columnas['7'] == "cod_ges_per_ini" && $columnas['8'] == "cod_ges_per_fin") ? true : false;
                $columna910 = ($columnas['9'] == "fecha_registro" && $columnas['10'] == "cod_mod") ? true : false;
                $columna1112 = ($columnas['11'] == "cod_emp" && $columnas['12'] == "cod_are_emp") ? true : false;
                $columna1314 = ($columnas['13'] == "objetivo_gral") ? true : false;
                $res = ($columna01 && $columna23 && $columna46 && $columna78 && $columna910 && $columna1112 && $columna1314);
                if($res)
                {
                  $respuesta = true;
                }
            }
        }
        return $respuesta;
    }

    /**
     * @param $excel
     * @return bool
     */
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

    /**
     * @param $archivo
     * @return bool
     */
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

    /**
     * @param $excel
     * @param $mensaje
     */
    public function migrar($excel, &$mensaje)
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
    }

    /**
     * @param $lista
     */
    public function insertarproyecto($lista)
    {
      $proyecto = new PerfilProyecto;
      $proyecto->id = $lista->codigo;
      $proyecto->codigo_proyecto = $lista->codigo_tesis;
      $proyecto->titulo = $lista->nombre;
      $nombreNormalizado = normaliza($proyecto->titulo);
      $proyecto->indice = $nombreNormalizado;
      $proyecto->descripcion = $lista->descripcion;
      $proyecto->estado = $lista->estado;
      $proyecto->terminado = false;
      $proyecto->codigo_gestion_ini_proyecto = $lista->cod_ges_per_ini;
      $proyecto->codigo_gestion_fin_proyecto = $lista->cod_ges_per_fin;
      $proyecto->cod_ges_fec = $lista->cod_ges_fec;
      $proyecto->fecha_registro = $lista->fecha_registro;
      $proyecto->cod_mod = $lista->cod_mod;
      $proyecto->cod_emp = $lista->cod_emp;
      $proyecto->fecha_registro = $lista->fecha_registro;
      $proyecto->area_emp = $lista->cod_are_emp;
      $proyecto->objetivo_general = $lista->objetivo_gral;
      $proyecto->save();
    }

    /**
     * @param $lista
     * @return bool
     */
    public function existe($lista)
    {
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

    /**
     * @param $id
     * @return bool
     */
    public function existeProyecto($id)
    {
        $respuesta = false;
        $existe = PerfilProyecto::where('id',$id)->get()->last();
        if($existe != NULL)
        {
          $respuesta = true;
        }
        return $respuesta;
    }

    /**
     * @param $idTutor
     * @param $idProf
     * @return bool
     */
    public function verificarRegistroExistente($idTutor, $idProf)
    {
        $respuesta = false;
        $registroEncontrado = ExceptuarTutor::where('tutor_id',$idTutor)->where('profesional_id',$idProf)->get()->first();
        if($registroEncontrado != null)
        {
            $respuesta = true;
        }
        return $respuesta;

    }

    /**
     * @param $fecha
     * @param $mensaje
     * @return array
     */
    public function mensaje($fecha, &$mensaje)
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

    /**
     * @param $rangoInicio
     * @param $rangoFinal
     * @return string
     */
    public function mensajeProfesional($rangoInicio, $rangoFinal)
    {
      $mensaje = "No se a modificado los Profesionales";
      $tamanio = Profesional::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
      if($tamanio != 0)
      {
          $mensaje = "Se modifico     :".$tamanio."      :Profesionales";
      }
      return $mensaje;
    }

    /**
     * @param $rangoInicio
     * @param $rangoFinal
     * @return string
     */
    public function mensajeAsignaTutor($rangoInicio, $rangoFinal)
    {
      $mensaje = "No se a modificado las Asignacion de Tutor";
      $tamanio = AsignaTutor::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
      if($tamanio != 0)
      {
          $mensaje = "Se modifico    :".$tamanio."      :Asignacion de Tutor";
      }
      return $mensaje;
    }

    /**
     * @param $rangoInicio
     * @param $rangoFinal
     * @return string
     */
    public function mensajeCarrera($rangoInicio, $rangoFinal)
    {
        $mensaje = "No se a modificado las Carreras";
        $tamanio = Carrera::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
            $mensaje = "Se modifico    :".$tamanio."     : Carrera";
        }
        return $mensaje;
    }

    /**
     * @param $rangoInicio
     * @param $rangoFinal
     * @return string
     */
    public function mensajeModalidad($rangoInicio, $rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Modalidad";
        $tamanio = Modalidad::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico     :".$tamanio."       :Modalidad";
        }
        return $mensaje;
    }

    /**
     * @param $rangoInicio
     * @param $rangoFinal
     * @return string
     */
    public function mensajeProyecto($rangoInicio, $rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Proyecto";
        $tamanio = PerfilProyecto::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico  :".$tamanio."   :Proyecto";
        }
        return $mensaje;
    }

    /**
     * @param $rangoInicio
     * @param $rangoFinal
     * @return string
     */
    public function mensajeArea($rangoInicio, $rangoFinal)
    {
        $mensaje = "No se a modificado ninguna Area";
        $tamanio = Area::whereBetween('created_at',[$rangoInicio,$rangoFinal])->count();
        if($tamanio != 0)
        {
          $mensaje = "Se modifico   :".$tamanio."   Area";
        }
        return $mensaje;
    }

    /**
     * @param $terminoBusqueda
     * @param $pagina
     * @return mixed
     */
    public function buscar($terminoBusqueda, $pagina)
    {
        $terminoBusqueda = normaliza($terminoBusqueda);
        $primerTermino = $terminoBusqueda.'%';
        $segundoTermino = '%'.$terminoBusqueda.'%';
        $tercerTermino = '%'.$terminoBusqueda;
        $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
        $proyectosEncontrados = PerfilProyecto::where('terminado',false)
        ->where(function($consulta) use ($terminosClave)
        {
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

    /**
     * @param $terminoBusqueda
     * @param $pagina
     * @return mixed
     */
    public function buscarEstudiante($terminoBusqueda, $pagina)
    {
         $terminoBusqueda = normaliza($terminoBusqueda);
         $primerTermino = $terminoBusqueda.'%';
         $segundoTermino = '%'.$terminoBusqueda.'%';
         $tercerTermino = '%'.$terminoBusqueda;
         $terminosClave = [$primerTermino,$segundoTermino,$tercerTermino];
         $estudiantesEncontrados = Estudiante::where(function($consulta) use ($terminosClave)
         {
             foreach($terminosClave as $terminoClave)
             {
                 $consulta->orWhere('indice','like',$terminoClave);
             }
         });
         $estudiantesEncontrados = $estudiantesEncontrados->get(['id'])->toArray();
         $idProyectos = ProyectoEstudiante::whereIn('estudiante_id',$estudiantesEncontrados)->get(['proyecto_id'])->toArray();
         $proyectosEstudiante = PerfilProyecto::whereIn('id',$idProyectos)->get();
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

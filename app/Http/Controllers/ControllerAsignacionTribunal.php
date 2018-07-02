<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Pagination\Paginator;

use App\Profesional;
use App\AsignaTribunal;
use App\Estudiante;
use App\PerfilProyecto;
use App\ProyectoTutor;
use App\ProyectoEstudiante;
use App\ExceptuarTutor;
use App\Responsable;
use DB;
use Mail;

class ControllerAsignacionTribunal extends Controller
{
    /**
     * @param Request $proyecto
     * @return mixed
     */
    public function crear(Request $proyecto)
    {
        $mensaje = Array();
        $proyectoId = $proyecto->proyecto_id;
        $listaProfId =array_map('intval', explode(',', $proyecto->tribunal_final));
        $responsable = Responsable::all()->last();
        $nombreProyecto = PerfilProyecto::where('id',$proyectoId)->get(['titulo'])->first();
        $listaProyectos = PerfilProyecto::where('titulo',$nombreProyecto->titulo)->get()->toArray();
        foreach ($listaProyectos as $proy)
        {
            $proyectoId = $proy["id"];
            foreach ($listaProfId as $profId)
            {
              $existe = $this->existeAsignacion($proyectoId,$profId,$mensaje);
              if($existe == null)
              {
                  if($this->verificarNumeroTribunales($proyectoId))
                  {
                    $this->registrarAsignacion($proyectoId,$profId);
                    $mensaje = array('titulo'=>'Correcto','mensaje'=>"Asignacion de tribunal registrada se envio un correo electronico notificando la asignacion",'codMensaje'=>1);
                  }
                  else
                  {
                    $mensaje = array('titulo'=>'Error','mensaje'=>"El proyecto ya cuenta con 4 tribunales asignados");
                  }
              }
              else
              {
                $mensaje = array('titulo'=>'Error','mensaje'=>"El tribunal ya está registrado");
              }
            }
            $this->enviarCorreo($proyectoId,$proyecto);
        }
        return Response::json($mensaje);
    }

    /**
     * @param $proyectoId
     * @param $profId
     */
    function registrarAsignacion($proyectoId, $profId)
    {
        $asignaTribunal = new AsignaTribunal;
        $asignaTribunal->proyecto_id = $proyectoId;
        $asignaTribunal->profesional_id = $profId;
        $asignaTribunal->renuncia = false;
        $asignaTribunal->save();
    }

    /**
     * @param $proyectoId
     * @param $proyecto
     */
    function enviarCorreo($proyectoId, $proyecto){
        $listaProfId =array_map('intval', explode(',', $proyecto->tribunal_final));
        $responsable = Responsable::all()->last();
        $idEstudiante = ProyectoEstudiante::where('proyecto_id',$proyectoId)->get(['estudiante_id'])->toArray();
        $estudiante = Estudiante::where('id',$idEstudiante)->first();
        $profesionales = Profesional::whereIn('id',$listaProfId)->get()->toArray();
        $perfil = PerfilProyecto::where('id',$proyectoId)->first();
        $nombreEstudiante = $estudiante->nombre . " " . $estudiante->apellido_paterno . " " . $estudiante->apellido_materno;
        $nombreResponsable = $responsable->nombre_completo;
        $nombreProyecto = $perfil->titulo;
        Mail::send('emails.notificacionResponsable', ['nombreEstudiante' => $nombreEstudiante,'profesionales'=>$profesionales,'nombreProyecto'=>$nombreProyecto,'nombreResponsable'=>$nombreResponsable], function ($m) use ($responsable,$nombreEstudiante) {
            $m->from('soporte@capsulesrl.org', 'Sistema Asignador de Tribunales');
            $m->to($responsable->correo, $responsable->nombre_completo)->subject('Asignacion de tribunal: ' . $nombreEstudiante);
        });
    }

    /**
     * @param $proyecto_id
     * @param $profId
     * @param $mensaje
     * @return mixed
     */
    private function existeAsignacion($proyecto_id, $profId, &$mensaje){
        $proyecto = AsignaTribunal::where('proyecto_id',$proyecto_id)->where('profesional_id',$profId)->where('renuncia',false)->first();
        return $proyecto;
    }

    /**
     * @param $proyectoId
     * @return bool
     */
    private function verificarNumeroTribunales($proyectoId){
        $numeroTribunales = AsignaTribunal::where('proyecto_id',$proyectoId)->where('renuncia',false)->get()->count();
        return ($numeroTribunales <= 3);
    }

    /**
     * @param $proyecto
     * @return array
     */
    public function existeProyecto($proyecto)
    {
        $mensaje = Array();
        $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get()->last();
        if($id_proyecto == NULL)
        {
          $mensaje = array('titulo'=>$proyecto,'mensaje'=>"no se encuentra registrado");
        }
        $id_proyecto = PerfilProyecto::where('id',$proyecto)->get()->last();
        if($id_proyecto == NULL)
        {
          $mensaje = array('titulo'=>$proyecto,'mensaje'=>"no se encuentra registrado");
        }
        return $mensaje;
    }

    /**
     * @param Request $proyecto
     * @return mixed
     */
    public function idProyecto(Request $proyecto)
    {
      $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get();
      return $id_proyecto;
    }

    /**
     * @param $tituloProyecto
     * @return mixed
     */
    public function renunciaTribunal($tituloProyecto){
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      $idProfeionalRenuncia = AsignaTribunal::where('proyecto_id',$idproyecto)->where('renuncia',true)->get(['profesional_id'])->toArray();
      if($idExceptionTutor != []){
        $profesional = Profesional::where('id','<>',$idExceptionTutor)
                                  ->where('id','<>',$idProfeionalRenuncia)->get()->toArray();
      }
      else{
          $profesional = Profesional::where('id','<>',$idProfeionalRenuncia)->get()->toArray();
      }
      return $profesional;
    }

    /**
     * @param $nombreProfesional
     * @param $pagina
     * @return mixed
     */
    public function buscarProfesional($nombreProfesional, $pagina){
        $proyectos = Array();
        $nombreProfesional = normaliza($nombreProfesional);
        $profesional = Profesional::where('indice',$nombreProfesional)->get()->last();
        if($profesional != null)
        {
          $idProfesional = $profesional->id;
          $proyectosProfesional = $this->cargaHoraria($idProfesional);
          $proyectos = $proyectosProfesional;

          Paginator::currentPageResolver(function() use ($pagina){
              return $pagina;
          });

          if($proyectos != [])
          {
              $proyectosPaginados = $proyectos->paginate(10);
          }else
          {
              $proyectosPaginados = new Paginator($proyectos,10); 
          }
        }
        return Response::json($proyectosPaginados,200);
    }

    /**
     * @param $profesionalId
     * @return array
     */
    public function cargaHoraria($profesionalId){
        $cantidadProyectos = 0;
        $proyectos = Array();
        $proyectoAsignado = AsignaTribunal::where('profesional_id',$profesionalId)
            ->where('renuncia',false)->get(['proyecto_id'])->toArray();

        if($proyectoAsignado != []){
            $proyectos = PerfilProyecto::whereIn('id',$proyectoAsignado)
                ->where('terminado',false);
        }
        return $proyectos;
    }

    /**
     * @param $indiceProy
     * @return mixed
     */
    public function verificarProyectoCulminado($indiceProy){
        $response = Array();
        $tituloProy = PerfilProyecto::where('titulo',$indiceProy)->where('terminado',true)->get(['titulo'])->toArray();
        if($tituloProy != []){
            $response = array("culminado"=>"true");
        }else{
            $response = array("culminado"=>"false");
        }
        return Response::json($response,200);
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
            ->where(function($consulta) use ($terminosClave) {
                foreach($terminosClave as $terminoClave)
                {
                    $consulta->orWhere('indice','like',$terminoClave);
                }
            });
        $proyectosValidos = collect();
        $proyectos = $proyectosEncontrados->get();
        foreach ($proyectos as $proyecto)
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

    /**
     * @param $idProyecto
     * @return mixed
     */
    public function proyecto($idProyecto){
    $respuesta = Array();
    $estudiante = $this->proyectoEstudiante($idProyecto);
    $respuesta = array('estudiantes'=>$estudiante);
    return Response::json($respuesta,200);
  }

    /**
     * @param $idProyecto
     * @return mixed
     */
    public function proyectoEstudiante($idProyecto){
       $estudianteId = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get(['estudiante_id'])->toArray();
       $estudiante = Estudiante::whereIn('id',$estudianteId)->get()->toArray();
       return $estudiante;
  }

}

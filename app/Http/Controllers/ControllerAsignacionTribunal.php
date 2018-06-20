<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use Illuminate\Pagination\Paginator;
// use App\Http\Controllers\ExceptuarTutor;
// use App\Http\Controllers\ControllerRenunciaTribunal;

use App\Profesional;
use App\AsignaTribunal;
use App\Area;
use App\Estudiante;
use App\PerfilProyecto;
use App\ProyectoTutor;
use App\ProyectoEstudiante;
use App\ExceptuarTutor;
use App\Responsable;
use DB;
use Mail;
use Log;

class ControllerAsignacionTribunal extends Controller
{
    public function crear(Request $proyecto){
        $mensaje = Array();
        $proyectoId = $proyecto->proyecto_id;
        $listaProfId =array_map('intval', explode(',', $proyecto->tribunal_final));
        $responsable = Responsable::all()->last();
        $nombreProyecto = PerfilProyecto::where('id',$proyectoId)->get(['titulo'])->first();
        $listaProyectos = PerfilProyecto::where('titulo',$nombreProyecto->titulo)->get()->toArray();
        foreach ($listaProyectos as $proy){
            $proyectoId = $proy["id"];
            foreach ($listaProfId as $profId) {
              Log::info("registrando asignacion " .$proyectoId . " " . $profId);
              $existe = $this->existeAsignacion($proyectoId,$profId,$mensaje);
              if($existe == null){
                  if($this->verificarNumeroTribunales($proyectoId)){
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

    function registrarAsignacion($proyectoId,$profId){ 
        Log::info("registrando asignacion " .$proyectoId . " " . $profId);
        $asignaTribunal = new AsignaTribunal;
        $asignaTribunal->proyecto_id = $proyectoId;
        $asignaTribunal->profesional_id = $profId;
        $asignaTribunal->renuncia = false;
        $asignaTribunal->save();
    }

    function enviarCorreo($proyectoId,$proyecto){
		//$proyectoId = $proyecto->proyecto_id;
        $listaProfId =array_map('intval', explode(',', $proyecto->tribunal_final));
        $responsable = Responsable::all()->last();
        $idEstudiante = ProyectoEstudiante::where('proyecto_id',$proyectoId)->get(['estudiante_id'])->toArray();
        $estudiante = Estudiante::where('id',$idEstudiante)->first();
        $profesionales = Profesional::whereIn('id',$listaProfId)->get()->toArray();
        $perfil = PerfilProyecto::where('id',$proyectoId)->first();
        $nombreEstudiante = $estudiante->nombre . " " . $estudiante->apellido_paterno . " " . $estudiante->apellido_materno;
        $nombreResponsable = $responsable->nombre_completo;
        $nombreProyecto = $perfil->titulo;
        Mail::send('emails.notificacionResponsable', ['nombreEstudiante' => $nombreEstudiante,'profesionales'=>$profesionales,'nombreProyecto'=>$nombreProyecto,'nombreResponsable'=>$nombreResponsable], function ($m) use ($responsable) {
            $m->from('soporte@capsulesrl.org', 'Sistema Asignador de Tribunales');

            $m->to($responsable->correo, $responsable->nombre_completo)->subject('Asignacion de tribunal estudiante');
        });
    }


    private function existeAsignacion($proyecto_id,$profId,&$mensaje){
        $proyecto = AsignaTribunal::where('proyecto_id',$proyecto_id)->where('profesional_id',$profId)->where('renuncia',false)->first();
        return $proyecto;
    }

    private function verificarNumeroTribunales($proyectoId){
        $numeroTribunales = AsignaTribunal::where('proyecto_id',$proyectoId)->where('renuncia',false)->get()->count();
        return ($numeroTribunales <= 3);
    }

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

    public function idProyecto(Request $proyecto)
    {
      $id_proyecto = PerfilProyecto::where('titulo',$proyecto)->get();
      return $id_proyecto;
      //$id = (int)$id_proyecto['0']->id;
      //$this->exceptuarTutores($id);
    }
// function terminada se necesita el titulo del proyecto
    public function exceptuarTutores($tituloProyecto)
    {
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      if($idExceptionTutor != []){
        $profesional = Profesional::where('id','<>',$idExceptionTutor)->get();
      }
      else{
          $profesional = Profesional::all();
      }
      return $profesional;
    }

// Resive el nombre del proyecto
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

    public function buscarProfesional($nombreProfesional, $pagina){
        $proyectos = Array();
        $nombreProfesional = $this->normaliza($nombreProfesional);
        $profesional = Profesional::where('indice',$nombreProfesional)->get()->last();
        if($profesional != null){
          // dd($profesional->id);
          $idProfesional = $profesional->id;
          $proyectosProfesional = $this->cargaHoraria($idProfesional);
          // dd($proyectosProfesional);
          $proyectos = $proyectosProfesional;

          Paginator::currentPageResolver(function() use ($pagina){
              return $pagina;
          });
          if($proyectos != []){
              $proyectosPaginados = $proyectos->paginate(10);
          }else{
              $proyectosPaginados = new Paginator($proyectos,10); 
          }
        }
        return Response::json($proyectosPaginados,200);
    }

    //Revise el id dl profesional nos muestra su carga horaria y sus proyectos
    //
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
    public function normaliza ($cadena)
    {
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }

    public function verificarProyectoCulminado($indiceProy){
        $response = Array();
        $tituloProy = PerfilProyecto::where('titulo',$indiceProy)->where('terminado',true)->get(['titulo'])->toArray();
        //dd($tituloProy);
        if($tituloProy != []){
            $response = array("culminado"=>"true");
        }else{
            $response = array("culminado"=>"false");
        }
        return Response::json($response,200);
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

  public function proyecto($idProyecto){
    $respuesta = Array();
    $estudiante = $this->proyectoEstudiante($idProyecto);
    $respuesta = array('estudiantes'=>$estudiante);
    return Response::json($respuesta,200);
  }

  public function proyectoEstudiante($idProyecto){
       $estudianteId = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get(['estudiante_id'])->toArray();
       $estudiante = Estudiante::whereIn('id',$estudianteId)->get()->toArray();
       return $estudiante;
  }

}

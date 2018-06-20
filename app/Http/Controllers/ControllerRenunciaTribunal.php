<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\Paginator;
use App\AsignaTribunal;
use App\RenunciaTribunal;
use App\PerfilProyecto;
use App\Profesional;
use App\ProyectoEstudiante;
use App\Estudiante;
use App\ProyectoTutor;
use App\Tutor;
use DB;
use Log;

class ControllerRenunciaTribunal extends Controller
{

    public function index( Request $request,$idProf,$idProy)
    {
        $nombreProy = \DB::table('proyectos')
            ->select('titulo')
            ->where('id',$idProy)->first();

        $nombreTribRenuncia = \DB::table('profesionales')
            ->select('*')
            ->where('id',$idProf)->first();

        $idTutor = \DB::table('asigna_tutores')
            ->select('tutor_id')
            ->where('proyecto_id',$idProy)->first();

        $idEstudiante = \DB::table('proyectos_estudiantes')
            ->select('estudiante_id')
            ->where('proyecto_id',$idProy)->first();

        if($idTutor != null){
            $nombreTutor = \DB::table('tutores')
                ->select('nombre','apellido_paterno','apellido_materno')
                ->where('id',$idTutor->tutor_id)->first();
        }
        else
        {
            $nombreTutor = (object) array("nombre"=>"undefined","apellido_paterno"=>"undefined","apellido_materno"=>"undefined");
        }

        if($idEstudiante != null){
            $nombreEstudiante = \DB::table('estudiantes')
                ->select('*')
                ->where('id',$idEstudiante->estudiante_id)->first();
        }
        else
        {
            $nombreEstudiante = (object) array("nombre"=>"undefined");
        }

        $uno = \DB::table('areas_proyectos')
            ->select('area_id')
            ->whereExists(function ($query) use ($idProy){
                $query->select(\DB::raw(1))
                    ->from('proyectos')
                    ->whereRaw('areas_proyectos.proyecto_id = ' . $idProy);//400 debe ser remplazado con id de la seleccion de proyecto
            });
        //encontramos su area(s) sub-area(s)
        $dos = \DB::table('areas')
            ->select('*')
            ->whereIn('id',$uno);
        $nombreAreas = $dos->get();
        //enlazamos todas las aras y subareas relacionadas con el proyecto
        $tres = \DB::table('areas')
            ->select('id')
            ->whereIn('indice', $dos->select('indice')); 
        //encontramos los id de los profesionales
        $cuatro =\DB::table('asigna_areas')
            ->select('profesional_id')
            ->whereIn('area_id',$tres->select('id'));
        try {
            $arrayProy[] = $idProy;
            $tribunal =\DB::table('asigna_tribunales')
                ->select('profesional_id')
                ->whereIn('proyecto_id',$arrayProy)->where('renuncia',false)->get();
            $idTribunales = json_decode(json_encode($tribunal), true);
        /*$nombresTribunal = $this->exceptuarTutores($nombreProy->titulo)
                    ->select('*')
        ->whereIn('id',$tribunal);*/
            $nombresTribunal=\DB::table('profesionales')->select('*')->whereIn('id',$idTribunales)->get();
        } catch (\Exception $e) {

        }
        return view('renunciaTribunal', compact('nombreProy','nombreTutor','idProy','nombreEstudiante','nombresTribunal','nombreAreas','nombreTribRenuncia'));

    }

    // public function buscarProfesional($terminoBusqueda)
    // {
    //     $terminoBusqueda = $this->normaliza($terminoBusqueda);
    //     $primerTermino = $terminoBusqueda.'%';
    //     $segundoTermino = '%'.$terminoBusqueda.'%';
    //     $tercerTermino = '%'.$terminoBusqueda;
    //     $terminosClave = [$primerTermino,$tercerTermino];
    //     $profesionalesEncontrados = Profesional::where(function($consulta) use ($terminosClave) {
    //         foreach($terminosClave as $terminoClave)
    //         {
    //             $consulta->orWhere('indice','like',$terminoClave);
    //         }
    //     });
    //     $profesionalesPaginados = $profesionalesEncontrados->paginate(10)->first();
    //     $idProfesional = $profesionalesPaginados->id;
    //     $proyectos = $this->renunciaProyectoProfesional($idProfesional);
    //     return Response::json($proyectos,200);
    // }
    //Muestra todos los proyectos que un profesional ReflectionFunction
    //Ordenados por fehca de creacion de forma descendente
    public function buscarProfesional($nombreProfesional, $pagina){
        $proyectos = Array();
        $proyecto = array("titulo"=>"profesinal","mensaje"=> "Ningun profesional habilitado coincide con esta busquesda");
        $nombreProfesional = $this->normaliza($nombreProfesional);
        $profesional = Profesional::where('indice',$nombreProfesional)->where('estado',true)->get()->last();
        if($profesional != null){
            $idProfesional = $profesional->id;
            $proyectosProfesional = $this->renunciaProyectoProfesional($idProfesional);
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

    private function renunciaProyectoProfesional($profesionalId){//resive el id del tribunal o del profesional
        $proyectoId = AsignaTribunal::where('profesional_id',$profesionalId)
            ->where('renuncia',true)->get(['proyecto_id'])->toArray();
        //  dd($proyectoId);
        $proyectos = PerfilProyecto::whereIn('id',$proyectoId)->orderBy('created_at', 'desc');
        return $proyectos;
    }

    public function renuncia(Request $peticion){
        $respuesta = Array();
        $idProfesional = $peticion->idProf;
        $idProyecto = $peticion->idProyecto;
        $tribunal = $this->proyectoTribunal($idProyecto);
        $estudiante = $this->proyectoEstudiante($idProyecto);
        $tutor = $this->proyectoTutor($idProyecto);
        $proyecto = PerfilProyecto:: where('id',$idProyecto)->get()->toArray();
        $respuesta = array('tribunal'=>$tribunal,'estudiante'=>$estudiante,'tutor'=>$tutor,'proyecto'=>$proyecto);
        return $respuesta;
    }

    public function proyectoTribunal($idProyecto){
        $tribunalId = AsignaTribunal::where('proyecto_id',$idProyecto)->get(['profesional_id'])->toArray();
        //$tribunal1 = AsignaTribunal::where('proyecto_id',$idProyecto)->get(['renuncia'])->toArray();
        $tribunal = Profesional::whereIn('id',$tribunalId)->get(['indice'])->toArray();
        return $tribunal;
    }
    public function proyectoEstudiante($idProyecto){
        $estudianteId = ProyectoEstudiante::where('proyecto_id',$idProyecto)->get(['estudiante_id'])-> toArray();
        $estudiante = Estudiante:: whereIn('id',$estudianteId)->get()->toArray();
        return $estudiante;
    }

    public function proyectoTutor($idProyecto){
        $tutorId = ProyectoTutor::where('proyecto_id',$idProyecto)->get(['tutor_id'])->toArray();
        $tutor = Tutor:: whereIn('id',$tutorId)->get()->toArray();
        return $tutor;
    }
    //  public function verificaProyecto()

    /**
     * Registra la renuncia de un proyecto recibe como parametro el id del profesional y del proyecto
     * como tambien los campos del formulario de renucia
     */
    public function registroRenuncia(Request $request)
    {
        $profesionalId = $request->profesional_id; 
        $proyectoId = $request->proyecto_id;
        $forRenuncia = $request->motivo_texto;
        $mensaje = Array();
        $nombreProyecto = PerfilProyecto::where('id',$proyectoId)->get(['titulo'])->first();
        $listaProyectos = PerfilProyecto::where('titulo',$nombreProyecto->titulo)->get()->toArray();
        foreach ($listaProyectos as $proy){
            $proyectoId = $proy["id"];
            if(!$this->existeRenuncia($profesionalId,$proyectoId)){
                Log::info("Registrando renuncia ". $forRenuncia . $profesionalId . $proyectoId);
                $this->registrarRenunciaProfesional($profesionalId,$proyectoId,$forRenuncia);
                $mensaje = array('titulo'=>'Correcto','mensaje'=>'La renuncia fue registrada');
            }else{
                $mensaje = array('titulo'=>'Error','mensaje'=>'La renuncia ya fue registrada anteriormente');
            }
        }
        return Response::json($mensaje,200);
    }

    public function existeRenuncia($profesionalId,$proyectoId)
    {
        $renuncia = AsignaTribunal::where('profesional_id',$profesionalId)->where('proyecto_id',$proyectoId)->where('renuncia',true)->get()->last();
        return ($renuncia != null); 
    }

    public function registrarRenunciaProfesional($profesionalId,$proyectoId,$forRenuncia){
        $asingacionRenuncia = AsignaTribunal::where('profesional_id',$profesionalId)
            ->where('proyecto_id',$proyectoId)
            ->get()->last();
        $asingacionRenuncia->renuncia = true;
        $asingacionRenuncia->save(); // actualiza el campo renuncia de asigna_tribunales
        //Registar el formulario de renuncia e la base de datos
        $renuncia = new RenunciaTribunal;
        $mensaje = Array();
        $renuncia->descripcion = $forRenuncia;
        $renuncia->fecha_renuncia = date("D M d, Y G:i");
        $renuncia->asigna_tribunales_id = $asingacionRenuncia->id;
        $renuncia->save();
    
    }

    public function proyectoDetalles($idProyecto,$idProfesional){
        $respuesta = Array();
        $estudiante = $this->proyectoEstudiante($idProyecto);
        $renuncia = $this->renunciaProyecto($idProyecto,$idProfesional);
        $respuesta = array('estudiantes'=>$estudiante,'renuncia'=>$renuncia);
        return Response::json($respuesta,200);
    }

    public function renunciaProyecto($idProyecto,$idProfesional){
        $asignaTribunalId = AsignaTribunal::where('proyecto_id',$idProyecto)->where('profesional_id',$idProfesional)->get(['id'])->toArray();
        $renuncia = RenunciaTribunal::whereIn('asigna_tribunales_id',$asignaTribunalId)->get();
        return $renuncia; 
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

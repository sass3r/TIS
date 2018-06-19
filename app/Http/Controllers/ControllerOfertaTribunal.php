<?php

namespace App\Http\Controllers;
use App\Http\Controllers\ControllerAsignacionTribunal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Profesional;
use App\AsignaTutor;
use App\AsignaTribunal;
use App\Area;
use App\PerfilProyecto;
use App\ProyectoTutor;
use App\ExceptuarTutor;
use App\AsignaTrinunal;

class ControllerOfertaTribunal extends Controller
{

    public function index( Request $request,$idProy)
    {
        $nombreProy = \DB::table('proyectos')
            ->select('titulo')
            ->where('id',$idProy)->first();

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
      //obtenemos los profecionales
    //  $oferta = $this->exceptuarTutores($nombreProy->titulo);
      $oferta = $this->exceptuarRenunciaTribunalTutor($nombreProy->titulo)
                ->select('*')
                ->whereIn('id',$cuatro)->limit(10)->get();

      $oferta2 =$this->exceptuarRenunciaTribunalTutor($nombreProy->titulo)
                ->select('*')
                ->orderBy('apellido_paterno')->paginate(10);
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
      return view('profPropuestos', compact('oferta','oferta2','nombreProy','nombreTutor','idProy','nombreEstudiante','nombresTribunal','nombreAreas'));

    }

    public function obtenerOferta(Request $request,$idProy,$pagina){
        $nombreProy = \DB::table('proyectos')
            ->select('titulo')
            ->where('id',$idProy)->first();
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
      //enlazamos todas las aras y subareas relacionadas con el proyecto
      $tres = \DB::table('areas')
                ->select('id')
                ->whereIn('indice', $dos->select('indice'));
      //encontramos los id de los profesionales
      $cuatro =\DB::table('asigna_areas')
                ->select('profesional_id')
                ->whereIn('area_id',$tres->select('id'));
      //obtenemos los profecionales
    //  $oferta = $this->exceptuarTutores($nombreProy->titulo);
      $oferta = $this->exceptuarRenunciaTribunalTutor($nombreProy->titulo)
                ->select('*')
                ->whereIn('id',$cuatro)->limit(10)->get();

      $oferta2 =$this->exceptuarRenunciaTribunalTutor($nombreProy->titulo)
                ->select('*')
                ->orderBy('apellido_paterno')->get();
      $ofertaFinal = $oferta->merge($oferta2);
      $tamResultados = count($ofertaFinal);
      $ofertaPaginada = $ofertaFinal->forPage($pagina,10);
      $resPorPagina = count($ofertaPaginada);
      $resultados = array("numeroResultados"=>$resPorPagina,"totalResultados"=>$tamResultados,"propuesta"=>$ofertaPaginada);
      return Response::json($resultados,200);
    
    }

    public function exceptuarTutores($tituloProyecto)
    {
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      if($idExceptionTutor != [] && count($idExceptionTutor) < 2){
        $profesional = Profesional::where('id','<>',$idExceptionTutor);
      }
      else{
        $profesional = Profesional::select('*');
      }
      return $profesional;
    }

    public function verificarRenunciante($nombreProf,$idProy){
        $response = Array();
        $indiceProf = $this->normaliza($nombreProf);
        $idProfesional = Profesional::where('indice',$indiceProf)->get(['id'])->toArray();
        $renuncia = AsignaTribunal::whereIn('profesional_id',$idProfesional)->where('proyecto_id',$idProy)->get(['renuncia'])->toArray();
        //dd($renuncia[0]["renuncia"]);
        //dd($renuncia);
        if($renuncia != []){
            if($renuncia[0]["renuncia"]== true){
                $response = array("renunciante"=>"true");
            }else{
                $response = array("renunciante"=>"false");
            }
        }
        return Response::json($response,200);
    }
    
    public function renunciaTribunal($tituloProyecto){
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      $idProfesionalRenuncia = AsignaTribunal::where('proyecto_id',$idproyecto)->where('renuncia',true)->get(['profesional_id'])->toArray();
      if($idExceptionTutor != []){
        $profesional = Profesional::where('id','<>',$idExceptionTutor)
                                  ->where('id','<>',$idProfesionalRenuncia)->get()->toArray();
      }
      else{
          $profesional = Profesional::where('id','<>',$idProfesionalRenuncia)->get()->toArray();
      }
      return $profesional;
    }

    public function exceptuarRenunciaTribunalTutor($tituloProyecto){
      $idproyecto = PerfilProyecto::where('titulo',$tituloProyecto)->get(['id'])->toArray();
      $idTutor = ProyectoTutor::whereIn('proyecto_id',$idproyecto)->get(['tutor_id'])->toArray();
      $idExceptionTutor = ExceptuarTutor::whereIn('tutor_id',$idTutor)->get(['profesional_id'])->toArray();
      $idProfesionalRenuncia = AsignaTribunal::where('proyecto_id',$idproyecto)->where('renuncia',true)->get(['profesional_id'])->toArray();
      $profesional = Profesional::select('*');
      if($idExceptionTutor != []){
          //$profesional = Profesional::where('id','<>',$idExceptionTutor);
          $profesional = Profesional::where(function($consulta) use ($idExceptionTutor) {
              foreach($idExceptionTutor as $idTutor){
                  $consulta->where('id','<>',$idTutor);
              }
          
          });
      }
      if($idProfesionalRenuncia !=[]){
        if($idExceptionTutor != []){
            //$profesional->where('id','<>',$idProfesionalRenuncia);
            $profesional = $profesional->where(function($consulta) use ($idProfesionalRenuncia) {
                  foreach($idProfesionalRenuncia as $idRenuncia){
                      $consulta->where('id','<>',$idRenuncia);
                  }
            });
        }else{
            //$profesional = Profesional::where('id','<>',$idProfesionalRenuncia);
            $profesional = Profesional::where(function($consulta) use ($idProfesionalRenuncia) {
                  foreach($idProfesionalRenuncia as $idRenuncia){
                      $consulta->where('id','<>',$idRenuncia);
                  }
            });
        }
      }
      return $profesional;
    }

    public function obtenerDetallesProf($idProfesional){
      $cuatro =\DB::table('asigna_areas')
                ->select('*')
                ->where('profesional_id',$idProfesional);

      $cinco = \DB::table('areas')
                ->select('*')
                ->whereIn('id', $cuatro->select('area_id'));
      $areasTribunal = $cinco->get();
    
      $tribunal =\DB::table('asigna_tribunales')
                  ->select('*')
                  ->where('profesional_id',$idProfesional)->where('renuncia',false)->count();
      $respuesta = array("areas"=>$areasTribunal,"numeroProyectos"=>$tribunal);
      return Response::json($respuesta,200);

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

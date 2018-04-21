<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\PerfilProyecto;
use App\Carrera;
use App\Modalidad;
use App\Estudiante;
use App\ObjetivoEspecifico;
use App\AsignaTutor;
use App\Profesional;
use App\Area;
use Log;
use DB;
class ControllerProyectoFinal extends Controller
{

    public function index()
    {
    }
    public function importarCSVsistemas(Request $request)
    {
        \Excel::load($request->excel,function($reader)
        {
            $excel = $reader->get();
            $perfil = $excel['1'];
            // dd($perfil);
            foreach ($perfil as $lista)
            {
                $asignarTutor = new AsignaTutor;
                $proyecto = new PerfilProyecto;
                $proyecto->titulo = trim($lista->titulo_proyecto_final);
                $proyecto->objetivo_general = $lista->objetivo_general;
                // dd($proyecto);
                $nombre = Carrera::where('nombre',$lista->carrera)->get()->last();
                if($nombre == NULL)
                {
                  $carrera = new Carrera;
                  $carrera->nombre = $lista->carrera;
                  $carrera->save();
                  $proyecto->carrera_id = $carrera->id;
                  // dd($proyecto->carrera_id);                  // dd($carrera->nombre);
                }
                else{
                    $proyecto->carrera_id = $nombre->id;
                    // dd($proyecto);
                }
                //Modalidad
                $modalidadNombre = Modalidad::where('nombre',$lista->modalidad_titulacion)->get()->last();
                // dd($modalidadNombre->id);

                if ($modalidadNombre == NULL)
                {
                    $modalidad = new Modalidad;
                    $modalidad->nombre = $lista->modalidad_titulacion;
                    $modalidad->save();
                    $proyecto->modalidad_id = $modalidad->id;
                    // dd($modalidad->nombre);
                }
                else
                {
                  $proyecto->modalidad_id = $modalidadNombre->id;
                }
                //Area
                $nombreArea = Area::where('nombre',$lista->area)->get()->last();
                // dd($nombreArea);
                // dd($nombreArea);

                if($nombreArea == NULL)
                {
                  $area = new Area;
                  $area->nombre = trim($lista->area);
                  $area->index = $this->normaliza($lista->area);
                  $area->save();
                  $proyecto->area_id = $area->id;
                  // dd($area->nombre);
                }
                else
                {
                    $proyecto->area_id = $nombreArea->id;
                }
                $proyecto->save();
                //Profesional
                $nombreProfesional = Profesional::where('nombre','=',$lista->nombre_tutor)
                                                  ->where('apellido_paterno','=',$lista->apellido_paterno_tutor)
                                                  ->get()
                                                  ->last();
                if($nombreProfesional == NULL)
                {
                    $profesional = new Profesional();
                    $nombre = $lista->nombre_tutor;
                    $apellido_paterno = $lista->apellido_paterno_tutor;
                    $apellido_materno = $lista->apellido_materno_tutor;
                    $nombre_normal = $this->normaliza($nombre);
                    $apellido_paterno_normal = $this->normaliza($apellido_paterno);
                    $apellido_materno_normal = $this->normaliza($apellido_materno);
                    $index = $nombre_normal . " " . $apellido_paterno_normal . " " .$apellido_materno_normal;
                    $profesional->index = $index;
                    $profesional->nombre = $lista->nombre_tutor;
                    $profesional->apellido_paterno = $lista->apellido_paterno_tutor;
                    $profesional->apellido_materno = $lista->apellido_materno_tutor;
                    $profesional->docente = false;
                    $profesional->estado = 'Habilitado';
                    $profesional->save();

                    $asignarTutor->proyecto_id = $proyecto->id;
                    $asignarTutor->profesional_id = $profesional->id;
                    $asignarTutor->tutor = true;
                    $asignarTutor->save();
                }
                else
                {
                    $asignarTutor->proyecto_id = $proyecto->id;
                    $asignarTutor->profesional_id = $nombreProfesional->id;
                    $asignarTutor->tutor = true;
                    $asignarTutor->save();
                }

                // dd($asignarTutor);
                $estudiante = new Estudiante;
                $estudiante->proyecto_id = $proyecto->id;
                $estudiante->nombre = $lista->nombre_postulante;
                $estudiante->apellido_paterno = $lista->apellido_paterno_postulante;
                $estudiante->apellido_materno = $lista->apellido_materno_postulante;
                $estudiante->save();

            }
        });
      return "importacion terminada";
    }

    public function importarCSVinformatica(Request $request)
    {

        \Excel::load($request->excel,function($reader)
        {
              Log::info("Migrando proyectos de informatica");
              $excel = $reader->get();
              $perfil = $excel['0'];
              Log::info("Cantidad de registros a importar " . count($perfil));
              //dd($perfil);
              foreach ($perfil as $lista)
              {
                  Log::info("Migrando proyecto: " .$lista->titulo_proyecto_final);
                  //fixed!
                  if($lista->titulo_proyecto_final == NULL)
                  {
                      Log::info("Se encontro una fila nula abortar operacion todos los proyectos fueron migrados");
                      break;
                  }
                  $asignarTutor = new AsignaTutor;
                  $proyecto = new PerfilProyecto;
                  $proyecto->titulo = trim($lista->titulo_proyecto_final);
                  $proyecto->objetivo_general = $lista->objetivo_general;
                  // dd($proyecto);
                  $nombre = Carrera::where('nombre',$lista->carrera)->get()->last();
                  if($nombre == NULL)
                  {
                    $carrera = new Carrera;
                    $carrera->nombre = $lista->carrera;
                    Log::info("Carrera no encontrada crear:" .$lista->carrera);
                    $carrera->save();
                    $proyecto->carrera_id = $carrera->id;
                    Log::info("Carrera creada id: " .$carrera->id);
                    // dd($proyecto->carrera_id);                  // dd($carrera->nombre);
                  }
                  else
                  {
                      Log::info("Carrera encontrada nombre: " . $nombre->nombre . " id:" . $nombre->id);
                      $proyecto->carrera_id = $nombre->id;
                      // dd($proyecto);
                  }
                  //Modalidad
                  $modalidadNombre = Modalidad::where('nombre',$lista->modalidad_titulacion)->get()->last();
                  // dd($modalidadNombre->id);

                  if ($modalidadNombre == NULL)
                  {
                      $modalidad = new Modalidad;
                      $modalidad->nombre = $lista->modalidad_titulacion;
                      $modalidad->save();
                      $proyecto->modalidad_id = $modalidad->id;
                      // dd($modalidad->nombre);
                  }
                  else
                  {
                    $proyecto->modalidad_id = $modalidadNombre->id;
                  }
                  //Area
                  $nombreArea = Area::where('nombre',$lista->area)->get()->last();
                  // dd($nombreArea);
                  // dd($nombreArea);

                  if($nombreArea == NULL)
                  {
                    $area = new Area;
                    $area->nombre = trim($lista->area);
                    $area->index = $this->normaliza($lista->area);
                    $area->save();
                    $proyecto->area_id = $area->id;
                    // dd($area->nombre);
                  }
                  else
                  {
                      $proyecto->area_id = $nombreArea->id;
                  }
                  $proyecto->save();
                  //Profesional
                  $nombreProfesional = Profesional::where('nombre','=',$lista->nombre_tutor)
                                                    ->where('apellido_paterno','=',$lista->apellido_paterno_tutor)
                                                    ->get()
                                                    ->last();
                  if($nombreProfesional == NULL)
                  {
                      $profesional = new Profesional();
                      $nombre = $lista->nombre_tutor;
                      $apellido_paterno = $lista->apellido_paterno_tutor;
                      $apellido_materno = $lista->apellido_materno_tutor;
                      $nombre_normal = $this->normaliza($nombre);
                      $apellido_paterno_normal = $this->normaliza($apellido_paterno);
                      $apellido_materno_normal = $this->normaliza($apellido_materno);
                      $index = $nombre_normal . " " . $apellido_paterno_normal . " " .$apellido_materno_normal;
                      $profesional->index = $index;
                      $profesional->nombre = $lista->nombre_tutor;
                      $profesional->apellido_paterno = $lista->apellido_paterno_tutor;
                      $profesional->apellido_materno = $lista->apellido_materno_tutor;
                      $profesional->docente = false;
                      $profesional->estado = 'Habilitado';
                      $profesional->save();

                      $asignarTutor->proyecto_id = $proyecto->id;
                      $asignarTutor->profesional_id = $profesional->id;
                      $asignarTutor->tutor = true;
                      $asignarTutor->save();
                  }
                  else
                  {
                      $asignarTutor->proyecto_id = $proyecto->id;
                      $asignarTutor->profesional_id = $nombreProfesional->id;
                      $asignarTutor->tutor = true;
                      $asignarTutor->save();
                  }

                  // dd($asignarTutor);
                  $nombreEstudiante = Estudiante::where('nombre',$lista->nombre_postulante)
                                                    ->where('apellido_paterno',$lista->apellido_paterno_postulante)
                                                    ->get()
                                                    ->last();

                  if($nombreEstudiante ==  null)
                  {
                      $estudiante = new Estudiante;
                      $estudiante->proyecto_id = $proyecto->id;
                      $estudiante->nombre = $lista->nombre_postulante;
                      $estudiante->apellido_paterno = $lista->apellido_paterno_postulante;
                      $estudiante->apellido_materno = $lista->apellido_materno_postulante;
                      $estudiante->save();
                    }
                    else
                    {
                      $estudiante->proyecto_id = $proyecto->id;
                      $estudiante->save();
                    }

              }
        });
        Log::info("importacion de proyectos terminada");
        return "importacion terminada";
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

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }
    public function show($id)
    {
        //
    }
    public function edit($id)
    {
        //
    }
    public function update(Request $request, $id)
    {
        //
    }
    public function destroy($id)
    {
        //
    }
}

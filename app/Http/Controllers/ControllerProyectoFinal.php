<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\PerfilProyecto;
use App\Carrea;
use App\Modalidad;
use App\Estudiante;
use App\ObjetivoEspecifico;
use App\AsignaTutor;
use log;
class ControllerProyectoFinal extends Controller
{

    public function index()
    {
        //
    }
    public function importarCSV(Request $request)
    {
        \Excel::load($request->excel,function($reader){
            $excel = $reader->get();
            $perfil = $excel['1'];
            dd($perfil);
            for($hoja=0;$hoja < 2; $hoja++){
              $perfil = $excel['hoja'];
              foreach ($perfil as $row) {
                    $proyecto = new PerfilProyecto;
                    $estudiante = new Estudiante;
                    $carrera = new Carrera;
                    $modalidad = new Modalidad;
                    $obEspecifico = new ObjetivoEspecifico;
                    $tuto = new Profesionales;
                    proyecto($proyecto,$row);
                    estudiante($estudiante,$row);
                    carrera($carrera,$row);
                    modalidad($modalidad,$row);
                    obEspecifico($obEspecifico,$row);
                    tutor($tutor,$row);
              }
            }
        });
      return "importacion terminada";
    }

    private function proyecto($proyecto,$row){
        $proyecto->titulo = $row->titulo_proyecto_final;
        $proyecto->objetivo_general= $row->objetivo_general;
        //$proyecto->descripcion = $row->descripcion;
        //$proyecto->fecha_inicio = $row->fecha_inicio;
        //$proyecto->periodo = $row->periodo;
        $proyecto->save();
    }
    private function tutor($tutor,$row){
        $verifica = verifica($row->nombre_tutor,$row->apellido_paterno,$row->apellido_materno);
      if($verifica->nombre == NULL){
        $tutor->nombre = $rown->nombre_tutor;
        $tutor->apellido_paterno = $row->apellido_paterno_tutor;
        $tutor->apellido_materno = $row->apellido_materno_tutor;
      }
      else{
        //$tutor->id = $verifica->id;
        $asigna = new AsignaTutor;
        $asigna->id_tutor = $tutor->verifica_id;
        $asigna->tutor = TRUE;

      }
      $tutor->save();
    }
    private function verfica($nombre_tutor,$apellido_paterno,$apellido_materno){
        $verifica = Profesionales::where(['nombre','apellido_paterno','apellido_materno'],
                                        $nombre_tutor,$apellido_paterno,$apellido_materno)
                                        ->get();
        return verifica;
    }
    private function estudiante($estudiante,$row){
        //$mensaje ="registro de estudiante exitoso";
        if($row->codigo_sis == $estudiante->codigo_sis){
            Log::info( "Usted ya esta registrado");
        }
        else{
          $estudiante->ci = $row->();
          $estudiante->nombre = $row->nombre;
          $estudiante->apellido_paterno = $row->apellido_paterno_postulante;
          if($row->apellido_materno != NULL){
              $estudiante->apellido_materno = $row->apellido_materno;
          }
          $estudiante->nombre_cuenta = $row->nombre_cuenta;
          $estudiante->telefono = $row->;
          $estudiante->direcion = $row->;
          $estudiante->email = $row->;
          $estudiante->fotografia = $row->;

        }
          $estudiante->save();
        //return $mensaje;
    }

    private function modalidad($modalidad,$row){
          $modalidad->nombre = $row->modalidad_titulacion;
          $modalidad->descripcion = $row->nombre;
          $modalidad->save();
    }

    private function carrera($carrera,$row){
        $aux = verificaCarrera($row->nombre);
        if($aux == NULL){
          $carrera->codigo_carrea = $row->carrera;
        }
        else{
          $carrera->carrera_id = $aux->get(['id']);
        }
        $carrea->save();
    }
    private function verificaCarrera($row){
        $carrera = $row->nombre;
        $carrea = Carrera::where('nombre',$carrera);
        return $carrera;
    }

    private function obEspecifico($objetivo,$row){
        $objetivo->nombre = $row->nombre;
        $obejtivo->descripcion = $row->descipcion;
        $objetivo->save();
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

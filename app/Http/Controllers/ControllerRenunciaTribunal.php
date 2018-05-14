<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ControllerRenunciaTribunal extends Controller
{

    public function index()
    {

    }

    public function renuncia($asignaTribunalId){
        $respuesta = false;
        $renuncia = RenunciaTribunal::where('asigna_tribunales_id',$asignaTribunalId)->get()->last();
        if($renuncia->renuncia == true){
            $respuesta = true;
        }
        return $respuesta;
    }

    public function create(Request $avandono)
    {
      $renuncia = new App\RenunciaTribunal;
      $mensaje = Array;
      $renuncia->descripcion = $avandono->descripcion;
      $renuncia->fecha_renuncia = getdate();
      $renuncia->renuncia = true;
      // $limite = $this->limite($renuncia->fecha_renuncia,$renuncia->fecha_asignacion,$mensaje);
      // if($limite){
      //     $renuncia->renuncia = true;
      // }
    }
    // public function limite($fecha_renuncia, $fecha_asignacion, &$mensaje)
    // {
    //   $mensaje = array('titulo'=>"Renuncia a ser tribunal",'mensaje'=> "<br>El tiempo maximo de renuncia es de 24H <br/>despues de la asignacion");
    //   $resultado = false;
    //   $horaRenuncia =
    //   $diferencia = ;
    //   $fechaLimite =;
    //   if(<= 24){
    //     $resultado = true;
    //     $mensaje = array('titulo'=>"Renuncia a ser tribunal",'mensaje'=>"Renuncia registrada con exito");
    //   }
    //     return $resultado;
    // }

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

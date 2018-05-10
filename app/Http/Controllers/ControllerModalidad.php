<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ControllerModalidad extends Controller
{
    public function index()
    {
        //
    }

    public function create($row)
    {   $modalidad = new Modalidad;
        $existe = existe($modalidad);
        if($existe == NULL){
            $modalidad->nombre = $now->nombre;
            $nodalidad->descripcion= $row->descripcion;
            save();
        }
        else{
          Log::info("La Modalidad".$existe."Ya existe");
        }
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
    public function importarModalidad(Request $request)
    {
        \Excel::load($request->excel,function($reader)
        {
            $excel = $reader->get();
            $perfil = $excel;
            $this->proyecto = $this->migrar($excel);
        });
        return $proyecto;
    }
    public function migrar($excel)
    {
      $mensaje = "no se a podido leer el archivo Excel";
      foreach ($excel => $value)
      {
        if($value->nombre != NULL)
        {
          $existe = $this->existe($value);
          if(!$existe)
          {
            $modalidad = new Modalidad;
            $modalidad->nombre = $value->nombre;
            $modalidad->descripcion = $value->descripcion;
            $mensaje = "modalidad se inserto con exito";
          }
          else{
            $mensaje = "la modalidad ya existe"
          }
        }
      }
      return $mensaje;
    }
}

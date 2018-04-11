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

    public function existe($row);
    {
        $modalidad = Modalidad::where('nombre',$row);
        return $modalidad->get(['id']);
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

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Area;

class ControllerArea extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    public function create(Request $request)
    {

    }

    public function importarCSV(Request $request)
    {
        \Excel::load($request->excel,function($reader){
            $excel = $reader->get();
            dd($excel);/*
            $reader->each(function($row){
                $area = new Area;
                $area->nombre = $row->nombre;
                $area->descripcion = $row->descripcion;
                if($row->subarea_id != null){
                    $area->subarea_id = $row->subarea_id;
                    dd($row->nombre,$row->descripcion);
                }
                $area->save();
            });*/
        });
      return "importacion terminada";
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

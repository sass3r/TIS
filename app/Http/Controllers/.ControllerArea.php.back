<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Area;

class ControllerArea extends Controller
{
    public function index()
    {
        //
    }
    public function create(Request $request)
    {
      //
    }

    public function importarCSV(Request $request)
    {
        \Excel::load($request->excel,function($reader){
            $excel = $reader->get();
            $excelArea = $excel['3'];
            foreach($excelArea as $row) {
                $area = new Area;
                $area->codigo = $row->codigo;
                $area->nombre =$row->nombre;
                $area->descripcion =$row->descripcion;
                $area->subarea_id =$row->codigo_subarea;
                $area->save();
            }
            dd($area);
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

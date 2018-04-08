<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Area;
use Log;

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
            Log::info("Iniciando importacion area");
            $excel = $reader->get();
            $excelArea = $excel['3'];
            $pendientes = Array();
            foreach($excelArea as $row) {
                $area = new Area;
                $codigo_area = $row->codigo;
                Log::info("codigo area " . $codigo_area);
                $id_actual = $area->currval();
                Log::info("id actual sequence " . $id_actual);
                if($codigo_area != $id_actual){
                  $id_actual = $area->setval($codigo_area);
                  Log::info("setval " . $id_actual);
                }
                $area->nombre =$row->nombre;
                $descripcion = $row->descripcion;
                if($descripcion != null){
                  $area->descripcion = $descripcion;
                }
                $subarea = intval($row->codigo_subarea);
                Log::info("subarea_id " . $subarea);
                if($subarea != 0){
                  if($subarea < $id_actual){
                    Log::info("subarea menor relacionar");
                    $area->subarea_id = $subarea;
                  }else if($subarea > $id_actual){
                    Log::info("subarea mayor pendiente");
                    array_push($pendientes,array(
                      'id' => $id_actual,
                      'subarea_id' => $subarea
                    ));
                  }
                }
                $area->save();
            }
            dd($pendientes);
        });
        Log::info("relacionando subareas pendientes");
        foreach($pendientes as $pendiente){
          $area_id = $pendiente->id;
          $subarea_id = $pendiente->subarea_id;
          $area = Area::find($area_id);
          $area->subarea_id = $subarea_id;
          $area->save();
        }
        Log::info("importacion terminada");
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

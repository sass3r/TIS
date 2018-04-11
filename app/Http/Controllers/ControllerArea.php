<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Area;
use Log;

class ControllerArea extends Controller
{
    public function index()
    {
        $areas = Area::all();
        return Response::json($areas,200);
    }

    public function buscar($area){
      $buscar= Area::where('nombre',$area)
                  ->get();
      return Response::json($buscar,200);
    }

    public function create(Request $request)
    {
      $nombre = $request->nombre;
      $descripcion = $request->descripcion;
      //$subarea = $request->subarea_id;
      $area = new Area;
      $area->nombre = $nombre;
      $area->descripcion = $descripcion;
      //$area->subarea_id = $subarea;
      $area->save();
      return "Area registrada satisfactoriamente";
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

    public function search($termino)
    {
        $termino = $this->normaliza($termino);
        Log::info("Busqueda " . $termino);
        $keywords = [$termino.'%','%'.$termino.'%','%'.$termino];
        $areas = Area::where(function($query) use ($keywords) {
            foreach($keywords as $keyword){
                $query->orWhere('index','like',$keyword);
            }
        })->paginate(10);
        return Response::json($areas,200);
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
                $nombre = trim($row->nombre);
                $nombre_normal = $this->normaliza($nombre);
                Log::info("nombre_normal: " . $nombre_normal);
                $area->nombre = $nombre;
                $area->index = $nombre_normal;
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

            Log::info("relacionando subareas pendientes");
            foreach($pendientes as $pendiente){
              $area_id = $pendiente['id'];
              $subarea_id = intval($pendiente['subarea_id']);
              $area = Area::find($area_id);
              Log::info("Actualizando " . $area->nombre . " id " . $area->id);
              Log::info("Relacionando subarea_id " . $subarea_id  );
              $area->update([
                  'subarea_id' => $subarea_id
              ]);
            }
            Log::info("importacion terminada");
        });
        return "importacion terminada";
    }

    public function normaliza($cadena){
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
}

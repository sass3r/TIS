<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\PerfilProyecto;


class ControllerProyectofinal extends Controller
{
    public function index()
    {
        //
    }
    public function importarCSV(Request $request)
    {
        \Excel::load($request->excel,function($reader){
            $excel = $reader->get();
            dd($excel);
            // dd($excelProfesional);

        });
      return "importacion terminada";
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

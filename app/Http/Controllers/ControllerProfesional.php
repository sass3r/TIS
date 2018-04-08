<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\Titulo;
class ControllerProfesional extends Controller
{
    public function index()
    {
        //
    }
    public function importarCSV(Request $request)
    {
        \Excel::load($request->excel,function($reader){
            $excel = $reader->get();
            $excelProfesional = $excel['2'];
            // dd($excelProfesional);
            foreach ($excelProfesional as $row) {
                $profesional = new Profesional;
                $titulo = new Titulo;
                $profesional->nombre = $row->nombre;
                $profesional->apellido_paterno = $row->apellido_paterno;
                $profesional->apellido_materno = $row->apellido_materno;
                $profesional->email = $row->correo;
                $profesional->carga_horaria = $row->carga_horaria;
                $profesional->nombre_cuenta = $row->nombre_cuenta;
                $profesional->telefono = $row->telefono;
                $profesional->direccion = $row->direccion;
                $profesional->fotografia = $row->perfil ;
                //$profesional->contrasenia = $row->contrasena_cuenta;
                $profesional->ci = $row->ci;
                $profesional->codigo_sis = $row->cod_sis;
                $profesional->docente = True;
                $profesional->estado = 'Habilitado';
                $profesional->save();
                $titulo->profesional_id = $profesional->id;
                $titulo->grado_academico = $row->titulo_docente ;
                $titulo->save();

            }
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

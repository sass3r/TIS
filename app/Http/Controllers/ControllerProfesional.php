<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\Titulo;
class ControllerProfesional extends Controller
{
    public function index()
    {

    }

    public function create(Request $request)
    {
        $codigo_sis = $request->codigo_sis;
        $ci = $request->ci;
        $nombre = $request->nombre;
        $apellido_paterno = $request->apellido_paterno;
        $apellido_materno = $request->apellido_materno;
        $index = $nombre . " " . $apellido_paterno . " " . $apellido_materno;
        $index = $this->normaliza($index);
        $carga_horaria = $request->carga_horaria;
        $nombre_cuenta = $request->nombre_cuenta;
        $telefono = $request->telefono;
        $direccion = $request->direccion;
        $email = $request->email;
        $fotografia = $request->fotografia;
        $docente = $request->docente;
        $estado = 'Habilitado';
        $titulo = new Titulo;
        $profesional = new Profesional;
        $profesional->codigo_sis = $codigo_sis;
        $profesional->ci = $ci;
        $profesional->nombre = $nombre;
        $profesional->apellido_paterno = $apellido_paterno;
        $profesional->apellido_materno = $apellido_materno;
        $profesional->index = $index;
        $profesional->carga_horaria = $carga_horaria;
        $profesional->nombre_cuenta = $nombre_cuenta;
        $profesional->telefono = $telefono;
        $profesional->direccion = $direccion;
        $profesional->email = $email;
        $profesional->fotografia = $fotografia;
        $profesional->docente = $docente;
        $profesional->estado = $estado;
        $profesional->save();
        //$titulo->profesional_id = $profesional->id;
        //$titulo->grado_academico = $grado_academico;
        //$titulo->save();
        return "Profesional registrado satisfactoriamente";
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
        $keywords = [$termino.'%','%'.$termino.'%','%'.$termino];
        $profesionales = Profesional::where(function($query) use ($keywords) {
            foreach($keywords as $keyword){
                $query->orWhere('index','like',$keyword);
            }
        })->paginate(10);
        return Response::json($profesionales,200);
    }

    public function importarCSV(Request $request)
    {
        \Excel::load($request->excel,function($reader){
            $excel = $reader->get();
            $excelProfesional = $excel['2'];
            foreach ($excelProfesional as $row) {
                $profesional = new Profesional;
                $titulo = new Titulo;
                $nombre = $row->nombre;
                $apellido_paterno = $row->apellido_paterno;
                $nombre_normal = $this->normaliza($nombre);
                $apellido_normal = $this->normaliza($apellido_paterno);
                $index = $nombre_normal . " " . $apellido_normal;
                $profesional->nombre = $nombre;
                $profesional->index = $index;
                $profesional->apellido_paterno = $apellido_paterno;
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

    public function normaliza ($cadena){
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿŔŕ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = strtolower($cadena);
        return utf8_encode($cadena);
    }
}

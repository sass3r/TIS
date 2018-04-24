<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Profesional;
use App\AsignaTutor;
use App\Area;
class ControllerAsignacionTribunal extends Controller
{
    public function index()
    {
        //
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
    public function exceptualTutor(){
        $profesionales = \DB::table('profesionales')
                              ->('asignaTribunales','asignaTribunales.profesional_id'='profesionales.id')
                              ->distinct()
                              ->select('profesionnales.*')
                              ->get();
        return $profeisonal;
    }
    public function exceptualTutores(){
        $profesionales = DB::table('profesionales')
                              ->join('asignaTribunales', function ($join) {
                                $join->on('profesionales.id', '=', 'asignaTribunales.profesional_id')
                                ->where('profesionales.id', '!=', 5);
        })
        ->get();
        return $profeisonal;
    }
}

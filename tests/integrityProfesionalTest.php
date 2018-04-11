<?php

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Database\Eloquent\Model;


class integrityProfesionalTest extends TestCase
{
    public function testIntegrityProfecional()
    {
      $dummyDataProf       = $this::DummysDataProf();
      $id                  =12;
      foreach ($dummyDataProf as $prof) {
        try {
          $select          = DB::table('profesionales')->select('*');
          $query           =$select->where('id', '=', $id)->get(['id'])[0];
          $this->assertEquals((object)$prof, $query);
        } catch (\Exception $e) {
          print("error Tabla 'profesionales' no encontrado id:");
          print($id);
          print($e);
        }

        $id                =$id+12;
      }

    }
    public static function DummysDataProf(){
      return $dummyData    = (object)array(['id'=>12, 'codigo_sis'=>null,
       'ci'                => null, 'nombre' => 'Indira Elva', 'apellido_paterno' => 'Camacho',
       'apellido_materno'  => 'Camacho','carga_horaria' => 'Tiempo Parcial', 'nombre_cuenta' => 'ind.cam',
       'telefono'          => 4529433,'direccion' => null, 'email' => 'agrofru@gmail.com',
       'fotografia'        => null, 'docente' => true, 'estado' => 'Habilitado',
       'updated_at'        => '2018-04-10 01:16:43', 'created_at' => '2018-04-10 01:16:43'],
       ['id'               =>24, 'codigo_sis'=>null,
        'ci'               => null, 'nombre' => 'Alvaro Hernando', 'apellido_paterno' => 'Carrasco',
        'apellido_materno' => 'Carrasco','carga_horaria' => 'Tiempo Parcial', 'nombre_cuenta' => 'alv.car',
        'telefono'         => 4233719,'direccion' => null, 'email' => " ",
        'fotografia'       => null, 'docente' => true, 'estado' => 'Habilitado',
        'updated_at'       => '2018-04-10 01:16:43', 'created_at' => '2018-04-10 01:16:43'],
       ['id'               =>36, 'codigo_sis'=>null,
        'ci'               => null, 'nombre' => 'Julio', 'apellido_paterno' => 'Medina',
        'apellido_materno' => 'Medina','carga_horaria' => 'Tiempo Parcial', 'nombre_cuenta' => 'jul.med',
        'telefono'         => 4233719,'direccion' => null, 'email' => " ",
        'fotografia'       => null, 'docente' => true, 'estado' => 'Habilitado',
        'updated_at'       => '2018-04-10 01:16:43', 'created_at' => '2018-04-10 01:16:43'],
       ['id'               =>48, 'codigo_sis'=>null,
        'ci'               => null, 'nombre' => 'Grover', 'apellido_paterno' => 'Cussi',
        'apellido_materno' => 'Cussi','carga_horaria' => 'Tiempo Parcial', 'nombre_cuenta' => 'gro.cus',
        'telefono'         => 0,'direccion' => null, 'email' => 'gcussi@yahoo.com',
        'fotografia'       => null, 'docente' => true, 'estado' => 'Habilitado',
        'updated_at'       => '2018-04-10 01:16:43', 'created_at' => '2018-04-10 01:16:43'],
       ['id'               =>60, 'codigo_sis'=>null,
        'ci'               => null, 'nombre' => 'Maria Benita', 'apellido_paterno' => 'Cespedes',
        'apellido_materno' => 'Cespedes','carga_horaria' => 'Tiempo Parcial', 'nombre_cuenta' => 'ben.ces',
        'telefono'         => 0,'direccion' => null, 'email' => 'cespedes@hotmail.com',
        'fotografia'       => null, 'docente' => true, 'estado' => 'Habilitado',
        'updated_at'       => '2018-04-10 01:16:43', 'created_at' => '2018-04-10 01:16:43'],
       ['id'               =>72, 'codigo_sis'=>null,
        'ci'               => null, 'nombre' => 'Ronald Edgar', 'apellido_paterno' => 'Patiño',
        'apellido_materno' => 'Patiño','carga_horaria' => 'Tiempo Parcial', 'nombre_cuenta' => 'edg.pat',
        'telefono'         => 0,'direccion' => null, 'email' => 'patino@hotmail.com',
        'fotografia'       => null, 'docente' => true, 'estado' => 'Habilitado',
        'updated_at'       => '2018-04-10 01:16:43', 'created_at' => '2018-04-10 01:16:43']);
    }
}

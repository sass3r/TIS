<?php

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;

use Illuminate\Database\Eloquent\Model;
class integrityAreaTest extends TestCase
{
    public function testIntegrityArea()
    {
      $dummyAreas         = $this::DummysArea();
      $id                 =0;
      foreach ($dummyAreas as $areas) {
        try {
          $select         = DB::table('areas')->select('*');
          $select2         = DB::table('areas')->select('nombre');

          $d=$select->where('id = {{$id}}')->get(['id']);
          $rr= $areas['id'];
          var_dump($rr);
          var_dump("ss: :". $id);
          var_dump($d[(int)$id]->id ." query:");
          //printf($areas['id']. "de :");
          //printf($d[(int)$id]->id. ": de : ");
          //print($id);
          $this->assertEquals($areas['id'], $d[(int)$id]->id);
        } catch (\Exception $e) {
          //print("error en:" . $id);
          //var_dump($areas['id']. "en error : :".  $d[(int)$id]->id);
        }

        $id               =$id+50;
      }

    }
    public static function DummysArea(){
      return $dummyData      = array(['id'=>1, 'nombre'=>'Base de Datos',
         'descripcion'    => "''", 'updated_at' => '2018-04-09 20:27:33',
         'created_at'     => '2018-04-09 20:27:33', 'subarea_id' => null],
         ['id'            =>51, 'nombre'=>'Procesamiento de Lenguaje Natural',
            'descripcion' => "''", 'updated_at' => '2018-04-09 20:27:33',
            'created_at'  => '2018-04-09 20:27:33', 'subarea_id' => 7],
         ['id'            =>101, 'nombre'=>null,
           'descripcion'  => null, 'updated_at' => null,
           'created_at'   => null, 'subarea_id' => null],
         ['id'            =>151, 'nombre'=>'Gestión de Sistemas',
           'descripcion'  => "La información que se maneja en una base de datos de una entidad financiera es de vital importancia, para ello se lleva un proceso el cual se desarrollará para verificar como se encuentran los datos, como actuarán ellos tras algún percance que pueda ocurrir y sobre todo la continuidad que puede tener la entidad con estos problemas y como se resolverán para que no ocurran en un futuro y mantenerlos controlados.", 'updated_at' => '2018-04-09 20:27:34',
           'created_at'   => '2018-04-09 20:27:34', 'subarea_id' => null],
         ['id'            =>201, 'nombre'=>'Arquitectura de la Informacion',
           'descripcion'  => "''", 'updated_at' => '2018-04-09 20:27:34',
           'created_at'   => '2018-04-09 20:27:34', 'subarea_id' => null],
         ['id'            =>251, 'nombre'=>'Aseguramiento de la calidad del software',
           'descripcion'  => "Area encargada de validar , verificar y controlar la calidad del producto de software", 'updated_at' => '2018-04-09 20:27:34',
           'created_at'   => '2018-04-09 20:27:34', 'subarea_id' => null],
         ['id'            =>301, 'nombre'=>'Software de Gestión',
           'descripcion'  => "''", 'updated_at' => '2018-04-09 20:27:34',
           'created_at'   => '2018-04-09 20:27:34', 'subarea_id' => null],
         ['id'            =>351, 'nombre'=>'Recuperacion de la Informacion',
           'descripcion'  => "''", 'updated_at' => '2018-04-09 20:27:35',
           'created_at'   => '2018-04-09 20:27:35', 'subarea_id' => null],
         ['id'            =>401, 'nombre'=>'Aplicacion Movil',
           'descripcion'  => "''", 'updated_at' => '2018-04-09 20:27:35',
           'created_at'   => '2018-04-09 20:27:35', 'subarea_id' => null],
         ['id'            =>451, 'nombre'=>'Planificación Automática',
           'descripcion'  => "La planificación automática es una disciplina de la inteligencia artificial que tiene por objeto la producción de planes (es decir, una planificación), típicamente para la ejecución de un robot u otro agente.", 'updated_at' => '2018-04-09 20:27:35',
           'created_at'   => '2018-04-09 20:27:35', 'subarea_id' => null],
         ['id'            =>501, 'nombre'=>'Aplicacion WEB',
           'descripcion'  => "Sistema de Informacion que esta en la Nube", 'updated_at' => '2018-04-09 20:27:35',
           'created_at'   => '2018-04-09 20:27:35', 'subarea_id' => null]);
    }
}

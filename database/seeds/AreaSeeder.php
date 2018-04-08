<?php

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        DB::table('areas')->insert(array(
            'nombre' => 'Base de Datos',
            'descripcion' => $faker->text
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Base de Datos Orientado a Objetos',
            'descripcion' => $faker->text,
            'subarea_id' => 1,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Base de Datos Temporales',
            'descripcion' => $faker->text,
            'subarea_id' => 1,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Base de Datos Distribuidas',
            'descripcion' => $faker->text,
            'subarea_id' => 1,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Base de Datos Multidimensional',
            'descripcion' => $faker->text,
            'subarea_id' => 1,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Base de Datos Dinamica',
            'descripcion' => $faker->text,
            'subarea_id' => 1,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Computacion Grafica',
            'descripcion' => $faker->text
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Sintesis de Imagenes',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Animacion',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Procesamiento de Imagenes',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Modelamiento Geometrico',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Sistemas CAD',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Diseño de interfaces',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
        DB::table('areas')->insert(array(
            'nombre' => 'Realidad Virtual',
            'descripcion' => $faker->text,
            'subarea_id' => 7,
        ));
    }
}

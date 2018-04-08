<?php

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProfesionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        DB::table('profesionales')->insert(array(
            'nombre' => 'Pablo Ramon',
            'apellido_paterno' => 'Azero',
            'apellido_materno' => 'Azero',
            'email' => 'pabloazero@memi.umss.edu.bo',
            'carga_horaria' => 'Tiempo Parcial',
            'nombre_cuenta' => 'pab.aze',
            'telefono' => '4252439',
            'direccion' => 'Programa Memi (UMSS).',
            'docente' => True,
            'estado' => 'Habilitado'
        ));
        DB::table('profesionales')->insert(array(
            'nombre' => 'Vladimir',
            'apellido_paterno' => 'Costas',
            'apellido_materno' => 'Costas',
            'email' => 'vcostas@cs.umss.edu.bo',
            'carga_horaria' => 'Tiempo Completo',
            'nombre_cuenta' => 'vla.cos',
            'telefono' => '4666037',
            'direccion' => 'Centro Memi - Area Informatica',
            'docente' => True,
            'estado' => 'Habilitado'
        ));
        DB::table('profesionales')->insert(array(
            'nombre' => 'Corina Justina',
            'apellido_paterno' => 'Flores',
            'apellido_materno' => 'Flores',
            'email' => 'corina@memi.umss.edu.bo',
            'carga_horaria' => 'Tiempo Parcial',
            'nombre_cuenta' => 'cor.flo',
            'telefono' => '4252439',
            'direccion' => 'Programa Memi (UMSS).',
            'docente' => True,
            'estado' => 'Habilitado'
        ));
    }
}

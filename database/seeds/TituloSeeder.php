<?php

use Illuminate\Database\Seeder;

class TituloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('titulos')->insert(array(
            'profesional_id' => 1,
            'grado_academico' => 'Lic.'
        ));
        DB::table('titulos')->insert(array(
            'profesional_id' => 2,
            'grado_academico' => 'Msc.'
        ));
        DB::table('titulos')->insert(array(
            'profesional_id' => 3,
            'grado_academico' => 'Lic.'
        ));
    }
}

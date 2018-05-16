<?php

use Illuminate\Database\Seeder;

class asigna_areasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('asigna_areas')->insert([
          'profesional_id' => 1,
          'area_id' =>36,
          'created_at'=>'2018-05-15 23:35:16',
          'updated_at'=>'2018-05-15 23:35:16',
        ]);
        DB::table('asigna_areas')->insert([
          'profesional_id' => 11,
          'area_id' =>36,
          'created_at'=>'2018-05-15 23:35:16',
          'updated_at'=>'2018-05-15 23:35:16',

        ]);
        DB::table('asigna_areas')->insert([
          'profesional_id' => 68,
          'area_id' =>7,
          'created_at'=>'2018-05-15 23:35:16',
          'updated_at'=>'2018-05-15 23:35:16',

        ]);
        DB::table('asigna_areas')->insert([
          'profesional_id' => 25,
          'area_id' =>7,
          'created_at'=>'2018-05-15 23:35:16',
          'updated_at'=>'2018-05-15 23:35:16',
        ]);

    }
}

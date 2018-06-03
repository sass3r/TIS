<?php

use Illuminate\Database\Seeder;

class RenunciaTribunalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'problemas de salud',
        'fecha_renuncia' => '2014-3-25',// 23:35:16',
        'asigna_tribunales_id'=>3,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'carga horaria sobrepasada',
        'fecha_renuncia' =>'2017-3-25',// 23:35:16',
        'asigna_tribunales_id'=>6,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'problemas de salud',
        'fecha_renuncia' =>'2014-6-20',// 23:35:16',
        'asigna_tribunales_id'=>7,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'carga horaria sobrepasada',
        'fecha_renuncia' =>'2003-6-21',// 23:35:16',
        'asigna_tribunales_id'=>11,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'problemas de salud',
        'fecha_renuncia' => '2013-6-22',// 23:35:16',
        'asigna_tribunales_id'=>12,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'renuncia a docencia en San Simon',
        'fecha_renuncia' => '2018-6-23',// 23:35:16',
        'asigna_tribunales_id'=>14,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'Problemas de salud',
        'fecha_renuncia' => '2004-5-2',// 23:35:16',
        'asigna_tribunales_id'=>16,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'Renuncia a docencia en San Simon',
        'fecha_renuncia' => '2013-4-27',// 23:35:16',
        'asigna_tribunales_id'=>22,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'problemas de salud',
        'fecha_renuncia' => '2001-1-6',// 23:35:16',
        'asigna_tribunales_id'=>25,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
      DB::table('renuncia_tribunal')->insert([
        'descripcion' => 'fallecido',
        'fecha_renuncia' => '1995-1-11',// 23:35:16',
        'asigna_tribunales_id'=>27,
        'created_at'=>'2018-05-15 23:35:16',
        'updated_at'=>'2018-05-15 23:35:16'
      ]);
    }
}

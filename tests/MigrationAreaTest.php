<?php

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class MigrationAreaTest extends TestCase
{
    public function testMigrationArea()
    {
      $this->visit('/')
       ->click('Selecciona')
       ->click('Areas');
    // ->attach('/Users/jhon/Downloads/informacionsobreproyectosdegradodocentesyareassolic', 'Reporte Proyectos Finales.xlsx');
    }

}

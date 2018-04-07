<?php

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // $this->call('UserTableSeeder');
        $this->call('AreaSeeder');
        $this->call('ProfesionalSeeder');
        $this->call('TituloSeeder');

        Model::reguard();
    }
}

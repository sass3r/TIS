<?php
use Silber\Bouncer\BouncerFacade;
use Illuminate\Database\Seeder;
use App\User;

class BouncerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rolAdmin = Bouncer::role()->create([
            'name' => 'administrador',
            'title' => 'Administrador',
        ]);

        $migrarRegistros = Bouncer::ability()->create([
            'name' => 'migrar-registros',
            'title' => 'Migrar registros excel',
            'url' => '/migraciones',
        ]);

        $asignarTribunal = Bouncer::ability()->create([
            'name' => 'asignar-tribunal',
            'title' => 'Asignar Tribunal',
            'url' => '/asigTribunal',
        ]);

        $accederGestor = Bouncer::ability()->create([
            'name' => 'acceder-gestor',
            'title' => 'Acceder Gestor',
            'url' => '/gestorDatos',
        ]);

        $registrarArea = Bouncer::ability()->create([
            'name' => 'registrar-area',
            'title' => 'Registrar area',
            'url' => '/areas/registrar',
        ]);

        $registrarProfesional = Bouncer::ability()->create([
            'name' => 'registrar-profesional',
            'title' => 'Registrar profesional',
            'url' => '/registrarProfesional',
        ]);


        $asignarAreaProfesional = Bouncer::ability()->create([
            'name' => 'asignar-areaprof',
            'title' => 'Asignar area a profesionales',
            'url' => '/profesionales/asignar-area',
        ]);

        $registrarRenuncia = Bouncer::ability()->create([
            'name' => 'registrar-renuncia',
            'title' => 'Registrar renuncia',
            'url' => '/profesionales/registrarRenuncia',
        ]);

        $registrarUsuario = Bouncer::ability()->create([
            'name' => 'registrar-usuario',
            'title' => 'Registrar usuario',
            'url' => '/registrarUsuario',
        ]);

        $registrarCulminacionProyecto = Bouncer::ability()->create([
            'name' => 'registrar-culminacion',
            'title' => 'Registrar culminacion de proyecto',
            'url' => '/registrarCulminacionProyecto',
        ]);

        $verRenunciasTribunales = Bouncer::ability()->create([
            'name' => 'ver-renuncias',
            'title' => 'Renuncias de tribunales',
            'url' => '/renuncias',
        ]);
        $verProyectosAsignados = Bouncer::ability()->create([
            'name' => 'ver-asignacion',
            'title' => 'Proyectos asignados a tribunales',
            'url' => '/proyectosAsignados',
        ]);

        $opcionInicio = Bouncer::ability()->create([
            'name' => 'opcion-inicio',
            'title' => 'Inicio',
            'url' => '/',
        ]);

        $opcionMenuLogin = Bouncer::ability()->create([
            'name' => 'opcion-login',
            'title' => 'Opciones',
            'url' => '#',
        ]);

        $accederTabProf = Bouncer::ability()->create([
            'name' => 'acceder-tab-prof',
        ]);


        $accederTabAreas = Bouncer::ability()->create([
            'name' => 'acceder-tab-areas',
        ]);

        $accederTabProy = Bouncer::ability()->create([
            'name' => 'acceder-tab-proy',
        ]);

        $accederTabUsr = Bouncer::ability()->create([
            'name' => 'acceder-tab-usr',
        ]);

        $accederPendiente = Bouncer::ability()->create([
            'name' => 'acceder-pendiente',
        ]);

        Bouncer::allow($rolAdmin)->everything();

        $rolUsuario = Bouncer::role()->create([
            'name' => 'usuario',
            'title' => 'Usuario',
        ]);

        Bouncer::allow($rolUsuario)->to($accederGestor);
        Bouncer::allow($rolUsuario)->to($verRenunciasTribunales);
        Bouncer::allow($rolUsuario)->to($verProyectosAsignados);
        Bouncer::allow($rolUsuario)->to($opcionInicio);
        Bouncer::allow($rolUsuario)->to($opcionMenuLogin);
        //Bouncer::allow($rolUsuario)->to($accederTabProf);
        Bouncer::allow($rolUsuario)->to($accederTabProy);

	    $userAdmin = new User;
		$userAdmin->name = "Administrador";
		$userAdmin->email = "admin@capsulesrl.org";
		$userAdmin->password = bcrypt('capsule');
		$userAdmin->save();
		$userAdmin->assign('administrador');


	    $userU = new User;
		$userU->name = "Usuario";
		$userU->email = "usuario@capsulesrl.org";
		$userU->password = bcrypt('capsule');
		$userU->save();
		$userU->assign('usuario'); 	
    }
}

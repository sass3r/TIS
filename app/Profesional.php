<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Profesional extends Model
{
    protected $table = 'profesionales';
    protected $primaryKey = 'id';

    public function titulos()
    {
        return $this->belongsTo('App\Titulo');
    }

    public function asignaAreas()
    {
      return $this->hasMany('App\AsignaArea');
    }

    public function asignaTribunales()
    {
      return $this->hasMany('App\AsignaTribunal');
    }

    public function exceptuarTutores()
    {
      return $this->hasMany('App\ExceptuarTutor');
    }

    public function modificarId($id)
    {
      $consulta = "SELECT setval('profesionales_id_seq'," . $id . ",false" . ")";
      $respuesta = DB::select($consulta);
      return intval($respuesta['0']->setval);
    }

    public function idActual()
    {
      $consulta = "SELECT last_value as last FROM profesionales_id_seq";
      $respuesta = \DB::select($consulta);
      return intval($respuesta['0']->last);
    }
}

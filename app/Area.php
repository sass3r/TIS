<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Area extends Model
{
    protected $table = 'areas';

    protected $fillable = ['id','nombre','descripcion','subarea_id','indice'];

    protected $primaryKey = 'id';

    // public function proyectos()
    // {
    //     return $this->hasMany('App\PerfilProyecto');
    // }

    public function areaProyecto(){
      return $this->hasMany('App\AreaProyecto');
    }

    public function asignaAreas()
    {
      return $this->hasMany('App\AsignaArea');
    }

    public function siguienteId()
    {
      $consulta = "SELECT nextval('areas_id_seq')";
      $respuesta = DB::select($consulta);
      return intval($respuesta['0']->nextval);
    }

    public function modificarId($id)
    {
      $consulta = "SELECT setval('areas_id_seq'," . $id . ",false" . ")";
      $respuesta = DB::select($consulta);
      return intval($respuesta['0']->setval);
    }

    public function idActual()
    {
      $consulta = "SELECT last_value as last FROM areas_id_seq";
      $respuesta = \DB::select($consulta);
      return intval($respuesta['0']->last);
    }
}

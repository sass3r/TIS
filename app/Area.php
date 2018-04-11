<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Area extends Model
{
    protected $table = 'areas';
<<<<<<< HEAD
    protected $fillable = ['id','nombre','descripcion','subarea_id'];
=======
    protected $fillable = ['nombre','descripcion','subarea_id','index'];
>>>>>>> 97da06e922f24cc427bb135e048484048d9c27c4
    protected $primaryKey = 'id';

    public function proyectos(){
        return $this->hasMany('App\PerfilProyecto');
    }

    public function asignaAreas(){
      return $this->hasMany('App\AsignaArea');
    }

    public function nextval(){
      $query = "SELECT nextval('areas_id_seq')";
      $next_id = DB::select($query);
      return intval($next_id['0']->nextval);
    }

    public function setval($id){
      $query = "SELECT setval('areas_id_seq'," . $id . ",false" . ")";
      $curr_val = DB::select($query);
      return intval($curr_val['0']->setval);
    }

    public function currval(){
      $query = "SELECT last_value as last FROM areas_id_seq";
      $curr_val = \DB::select($query);
      return intval($curr_val['0']->last);
    }

}

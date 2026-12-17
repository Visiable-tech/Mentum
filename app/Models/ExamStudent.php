<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class ExamStudent extends Authenticatable {
 protected $table='exam_students'; protected $guarded=['id']; protected $hidden=['password','remember_token'];
 protected function casts(): array {return ['password'=>'hashed','active'=>'boolean','must_change_password'=>'boolean'];}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user extends Model
{
	protected $table = 'tb_user';
    protected $fillable = ['id', 'nama', 'email', 'email_verified_at', 'password','remember_roken', 'created_at', 'updated_at'];

    public function User()
    {
    	return $this->hasOne('App\models\User', 'id', 'id');
    }
    public function Dosen()
    {
    	return $this->hasOne('App\models\Dosen', 'nip', 'id');
    }
}

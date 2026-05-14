<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class dosen extends Model
{
    protected $table = 'tb_dosen';
    protected $fillable = ['id', 'nip', 'prodi', 'created_at', 'updated_at'];

    public function Dosen()
    {
    	return $this->hasOne('App\models\Dosen');
    }
    public function User()
    {
    	return $this->hasOne('App\models\User');
    }
}

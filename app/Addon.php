<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $table = 'addons'; 

    protected $fillable = ['id','name','unique_identifier','version','activated','image','purchase_code','created_at','updated_at'];
}

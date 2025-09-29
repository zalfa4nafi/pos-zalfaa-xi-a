<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class custumers extends Model
{
    //
    protected $table = 'custumers';
    protected $primaryKey = 'custumer_id';
    protected $fillable = ['name','phone','address'];
}

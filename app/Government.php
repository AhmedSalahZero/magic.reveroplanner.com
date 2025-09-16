<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Government extends Model
{
    use SoftDeletes;                 
    protected $guarded = [];    
    public function cities()
    {
        return $this->hasMany('App\City','government_id');
    }
}

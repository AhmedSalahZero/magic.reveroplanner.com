<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class City extends Model
{

    protected $guarded = [];
    public function getLangNameAttribute()
    {
        $name = "name_".app()->getLocale();
        return $this->$name;
    }
}

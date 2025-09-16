<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    public function getLangNameAttribute()
    {
        $name = "name_".app()->getLocale();
        return $this->$name ;
    }
}

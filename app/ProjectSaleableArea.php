<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectSaleableArea extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    public function projectLand()
    {
        return $this->belongsTo('App\ProjectLand', 'project_land_id');
    }
    public function saleableAreasAnnualRate()
    {
        return $this->hasMany('App\ProjectSaleableAreasAnnualRate','foreign_id');
    }
    public function saleableAreasAnnualRateGet($type)
    {
        return $this->hasMany('App\ProjectSaleableAreasAnnualRate','foreign_id')->where('type',$type)->get();
    }
}

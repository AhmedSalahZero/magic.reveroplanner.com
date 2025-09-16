<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConstructionLandScapePlan extends Model
{
    use SoftDeletes;
    protected $table ='construction_land_scape_plans';
    protected $guarded=[];
    public function saleableAreasAnnualRate()
    {
        return $this->hasMany('App\ProjectSaleableAreasAnnualRate','foreign_id');
    }
    public function saleableAreasAnnualRateGet($type)
    {
        return $this->hasMany('App\ProjectSaleableAreasAnnualRate','foreign_id')->where('type',$type)->get();
    }
}

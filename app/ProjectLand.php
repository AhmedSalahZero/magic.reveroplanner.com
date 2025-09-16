<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\ProjectTrait;
use Carbon\Carbon;
class ProjectLand extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    public function owner(){
        return $this->belongsTo('App\User','user_id');
    }
 
    public function getSlugNameAttribute($slug)
    {
        return $this->slug . '-' . $this->id;
    }
    public function plans()
    {
        return $this->hasMany(ProjectSaleableArea::class);
    }
    public function sharingLinks()
    {
        return $this->hasMany(Sharing::class);
    }
    public function constructionLandplans()
    {
        return $this->hasMany(ConstructionLandScapePlan::class);
    }
    public function constructionLandplan($type)
    {
        return $this->where('type',$type)->first();
    }


    public function expensesPlan()
    {
        return $this->hasOne('App\ExpensesPlan', 'project_land_id', 'id');
    }
    public function sensitivity()
    {
        return $this->hasOne('App\Sensitivity', 'project_land_id', 'id');
    }
    public function getProjectEndDateAttribute()
    {
        $dt = Carbon::parse($this->start_date);
        $duration = $this->duration != 0 ? ($this->duration*12)-1 : 0;
        $final_date = $dt->addMonths($duration)->format('M-Y');
        return $final_date;
    }
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    public function city()
    {
        return $this->belongsTo(State::class,'state_id');
    }
    public function region()
    {
        return $this->belongsTo(City::class,'city_id');
    }

}

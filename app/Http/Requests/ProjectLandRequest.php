<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectLandRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $project_start_date = request()->start_date;
        $project_mix_use_validation = (request()->residential == null) && (request()->commercial == null) && (request()->administrative == null) && (request()->medical == null) ? 'required' : '';
        if(request()->submit_button == "next" ){
            return [
                'month' => 'required',
                'year' => 'required',
                'country_id' => 'required',
                'duration' => 'required',
                'selling_start_month' =>'required',
                'selling_start_year' =>'required',
                'land_area' =>'required',
                'land_cost' =>'required',
                'installment_count' => "nullable|numeric|min:1",
                'selling_start_date' => "after_or_equal:".$project_start_date,
                'project_mix_use_validation' => $project_mix_use_validation,
            ];
        }elseif (request()->submit_button == "save") {
            return redirect()->route('main.project.page',[$this->route()->projectLand->id]);
        }
    }

    public function messages()
    {
        return [
            'project_mix_use_validation.required' => __('You Must Fill At Lest One Field'),

        ];


    }
}

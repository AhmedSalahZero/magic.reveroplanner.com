<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConstructionLandScapePlanRequest extends FormRequest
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
        $project_start_date = request()->project_start_date;

        $total_annual_rate = array_sum(request()->annual_rate);
        return [
            'builtup_area' => request()->type == 'construction_plan' ? 'required|numeric|min:0' : '',
            'month' => request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '',
            'year' => request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '',
            'start_date' => "nullable|after_or_equal:".$project_start_date,
            'cost_per_unit' => request()->builtup_area != 0 && request()->builtup_area != null ? 'required|numeric|min:0' : 'nullable|numeric|min:0',
            'annual_progression_rate' => request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '',
            'contingency_rate' => request()->builtup_area != 0 && request()->builtup_area != null ? 'required|numeric|min:0' : 'nullable|numeric|min:0',
            'down_payment' => request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '',
            'total_percentage' =>  request()->builtup_area != 0 && request()->builtup_area != null && $total_annual_rate != 100 ? 'required' : '',

        ];
    }
    public function messages()
    {
       return [
           'total_percentage.required' => __('Total Percentages Must Equal 100%'),
           'builtup_area.required' =>  request()->type == 'construction_plan' ? __("Total Built-Up Area Is Required And Must Be Greater Than 0") : __('Total Landscape Area Is Required And Must Be Greater Than 0'),
           'builtup_area.min' => request()->type == 'construction_plan' ? __("Total Built-Up Area Is Required And Must Be Greater Than 0") : __('Total Landscape Area Is Required And Must Be Greater Than 0'),
       ];
    }
}

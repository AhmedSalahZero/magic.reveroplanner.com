<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectSaleableAreaRequest extends FormRequest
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
        $total_annual_rate = array_sum(request()->annual_rate);
        $total_collection = request()->down_payment + request()->annual_collection_rate + request()->installment_collection_rate ;
        return [
            'selling_price' => 'required|numeric|min:0',
            'annual_progression_rate' => 'nullable|numeric',
            'down_payment' => 'required',
            'installment_collection_rate' => 'required|numeric',
            'installment_collection_count'=> request()->installment_collection_rate >0 && request()->installment_collection_rate !=null ? 'required_unless:down_payment,100' : '',
            'annual_collection_count'=> request()->annual_collection_rate >0 && request()->annual_collection_rate !=null ? 'required_unless:down_payment,100|numeric|min:1' : '',
            'total_percentage' => $total_annual_rate != 100 ? 'required' : '',
            'total_collection' => $total_collection != 100 ? 'required' : '',
            'installment_collection_interval' => 'required_unless:down_payment,100',
        ];
    }
    public function messages()
    {
       return [
           'total_percentage.required' => __('Total Percentages Must Equal 100%'),
           'total_collection.required' => __('Total Percentages of [ Down Payment & Total Annual Collection & Total Installment Collection ] Must Equal 100%'),
       ];
    }
}

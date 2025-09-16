<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpensesPlanRequest extends FormRequest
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
        return [
            // 'marketing_campain' => 'required',
            // 'monthly_marketing_expensese' => 'required',
            // 'sales_commission_rate' => 'required',
            'sales_commission_payment_interval' => request()->sales_commission_rate > 0 && request()->sales_commission_rate != null ?  'required' : '',
            // 'monthly_general_expenses' => 'required',
            // 'expenses_annual_progression' => 'required',
        ];
    }
}

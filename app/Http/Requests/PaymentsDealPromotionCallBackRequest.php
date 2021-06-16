<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PaymentsDealPromotionCallBackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    /*public function authorize()
    {
        return false;
    }*/

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'payment_user_id' => 'required',
            'user_email' => 'required',
            'item_promotion_id' => 'required',
            'client.email' => 'required|email',
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            'payment_user_id.required' => 'User ID is required!',
            'user_email.required' => 'User Email is required!',
            'item_promotion_id.required' => 'Item Promotion ID is required!',
            'client.email.required' => 'Client Data is required!'
        ];
    }
}

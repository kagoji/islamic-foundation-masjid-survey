<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PartnerVerificationDocumentStoreRequest extends FormRequest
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
            'document_type' => 'required|string|in:id_card,passport,driver_license',
            'document_front_side' => 'required|regex:/(data:image\/[^;]+;base64[^"]+)/',
            'document_back_side' => 'required_if:document_type,id_card,driver_license|regex:/(data:image\/[^;]+;base64[^"]+)/',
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
            'document_type.required' => 'Document type is required!',
            'document_type.in' => 'Document type not matched',
            'document_front_side.required' => 'Document front side image is required!',
            'document_front_side.regex' => 'Document front side image must be base64 encoded image!',
            'document_back_side.required' => 'Document back side image is required!',
            'document_back_side.regex' => 'Document back side image must be base64 encoded image!',
            'document_back_side.required_if' => 'Document back side image required for these selected type document!',
        ];
    }

    /**
     * Validation error message
     * @return json
     */
    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(response()->json($validator->errors(), 400));
    }
}

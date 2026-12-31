<?php

namespace App\Http\Requests\Employee;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'emp_name' => 'required|string|max:100',
            'emp_email' => 'required|email|max:100|unique:employees,emp_email',
            'emp_phone' => 'required|string|max:15|unique:employees,emp_phone',
            'emp_address' => 'required|string',
            'emp_designation' => 'required|string|max:50',
            'emp_joining_date' => 'required|date_format:Y.m.d',
            // 'emp_status' => 'required|in:active,inactive',
        ];
    }

    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(response()->json([
            'message' => $validator->errors(),
            'success' => false
        ], 422)
        );
    }
}

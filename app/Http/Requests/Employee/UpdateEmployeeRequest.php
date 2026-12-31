<?php

namespace App\Http\Requests\Employee;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateEmployeeRequest extends FormRequest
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
            'emp_name' => 'sometimes|required|string|max:100',
            'emp_email' => 'sometimes|required|email|max:100|unique:employees,emp_email,' . $this->route('employeeId'),
            'emp_phone' => 'sometimes|required|string|max:15|unique:employees,emp_phone,' . $this->route('employeeId'),
            'emp_address' => 'sometimes|required|string',
            'emp_designation' => 'sometimes|required|string|max:50',
            'emp_joining_date' => 'sometimes|required|date_format:Y.m.d',
            'emp_status' => 'sometimes|required|in:active,inactive',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => $validator->errors(),
            'success' => false
        ], 422)
        );
    }
}

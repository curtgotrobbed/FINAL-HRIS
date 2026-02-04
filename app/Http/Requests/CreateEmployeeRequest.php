<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class CreateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isHR() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           /* =========================================================
             | EMPLOYEE PROFILE (employee_profiles)
             ========================================================= */
            'employee_number' => [
                'required',
                'string',
                'max:50',
                'unique:employee_profiles,employee_number',
            ],

            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],

            'position_id' => [
                'required',
                'integer',
                'exists:positions,id',
            ],

            'supervisor_id' => [
                'required',
                'integer',
                'exists:supervisors,id',
            ],

            /* =========================================================
             | PERSONAL DETAILS (personal_details)
             ========================================================= */
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'date_of_birth' => [
                'required',
                'date',
            ],

            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'marital_status' => [
                'required',
                'string',
                'max:50',
            ],

            'educational_attainment' => [
                'required',
                'string',
                'max:255',
            ],

            'contact_number' => [
                'required',
                'string',
                'max:20',
            ],

            // Government numbers grouped in PersonalDetails
            'sss_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            'philhealth_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            'pagibig_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            'tin_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            /* =========================================================
             | EMPLOYMENT DETAILS (employment_details)
             ========================================================= */
            'date_hired' => [
                'required',
                'date',
            ],

            'employment_status' => [
                'required',
                Rule::in([
                    'Probationary',
                    'Contractual',
                    'Regular',
                    'Separated',
                ]),
            ],

            // If you are using employment history
            'effective_start' => [
                'required',
                'date',
            ],

            'effective_end' => [
                'nullable',
                'date',
                'after:effective_start',
            ],

            'is_current' => [
                'required',
                'boolean',
            ],

            /* =========================================================
             | CONTRACT (contracts) – OPTIONAL
             ========================================================= */
            'contract_start_date' => [
                'nullable',
                'date',
            ],

            'contract_end_date' => [
                'nullable',
                'date',
                'after:contract_start_date',
            ],

            'contract_details' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Custom validation messages (optional but professional)
     */
    public function messages(): array
    {
        return [
            'employee_number.unique' => 'Employee number already exists.',
            'effective_end.after' => 'Effective end date must be after the start date.',
            'contract_end_date.after' => 'Contract end date must be after the start date.',
        ];
    }
}

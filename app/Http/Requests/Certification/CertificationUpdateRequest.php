<?php

namespace App\Http\Requests\Certification;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CertificationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'details' => 'required|array',

            'details.*.id' => 'required|integer',
            'details.*.title' => 'required|string',
            'details.*.description' => 'nullable|string',

            // 🔹 items = OBJECT
            'details.*.items' => 'required|array',
            'details.*.items.id' => 'required|integer',
            'details.*.items.title' => 'required|string',
            'details.*.items.subtitle' => 'required|string',
            'details.*.items.description' => 'nullable|string',
            'details.*.items.certification_number' => 'required|string',
            'details.*.items.registration_date' => 'required|date',

            'details.*.items.file' => 'nullable|file|mimes:pdf|max:5120',
        ];
    }

    public function validatedData(): array
    {
        return array_merge($this->validated(), [
            'updated_by' => $this->header('X-Username'),
        ]);
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => 'Invalid input. Please check your data.',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}

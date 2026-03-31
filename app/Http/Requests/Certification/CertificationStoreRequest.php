<?php

namespace App\Http\Requests\Certification;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CertificationStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'details' => 'required|array|min:1',

            'details.*.title' => 'required|string|max:255',
            'details.*.description' => 'nullable|string',

            // 🔹 items = OBJECT
            'details.*.items' => 'required|array',
            'details.*.items.title' => 'required|string|max:255',
            'details.*.items.subtitle' => 'required|string|max:255',
            'details.*.items.description' => 'nullable|string',
            'details.*.items.certification_number' => 'required|string|max:128',
            'details.*.items.registration_date' => 'required|date',
            'details.*.items.file' => 'nullable|file|mimes:pdf|max:5120',
        ];
    }

    public function validatedData(): array
    {
        return array_merge($this->validated(), [
            'owned_id'    => $this->header('X-User-ID'),
            'created_by'  => $this->header('X-Username'),
            'updated_by'  => $this->header('X-Username'),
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

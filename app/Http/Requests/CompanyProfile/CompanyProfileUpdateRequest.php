<?php

namespace App\Http\Requests\CompanyProfile;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CompanyProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'parent_id' => ['nullable', 'integer', 'exists:content_abouts,id'],
        'details' => ['required', 'array', 'min:1'],

        'details.*.id' => ['nullable', 'integer', 'exists:content_abouts,id'],
        'details.*.lang' => ['required', 'in:id,en'],
        'details.*.icon' => ['nullable', 'string', 'max:255'],
        'details.*.title' => ['required', 'string', 'max:255'],
        'details.*.subtitle' => ['nullable', 'string', 'max:255'],
        'details.*.description' => ['nullable', 'string'],
    ];
}


    public function messages(): array
    {
        return [
            'title.max' => 'Judul maksimal 255 karakter.',
            'subtitle.max' => 'Subjudul maksimal 255 karakter.',
            'icon.max' => 'Icon maksimal 255 karakter.',
        ];
    }

    public function validatedData(): array
    {
        return array_merge($this->validated(), [
            'updated_by' => $this->header('X-Username'),
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        logger()->error('UPDATE VALIDATION FAILED', [
        'errors' => $validator->errors()->toArray(),
        'input'  => $this->all(),
    ]);
        throw new HttpResponseException(
            response()->json([
            'status' => false,
            'message' => 'Invalid input. Please check your data.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}

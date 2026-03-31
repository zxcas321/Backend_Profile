<?php

namespace App\Http\Requests\Management;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContentManagementStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'details' => ['required', 'array', 'min:1'],

            'details.*.lang' => ['required', 'in:id,en'],
            'details.*.name' => ['required', 'string', 'max:255'],
            'details.*.position' => ['required', 'string', 'max:255'],
            'details.*.description' => ['nullable', 'string'],

            'details.*.type' => ['required'],
            'details.*.sequence_number' => ['required', 'integer'],
            'details.*.start_period' => ['required', 'integer'],
            'details.*.end_period' => ['nullable', 'integer'],
            'details.*.photo' => ['nullable', 'image', 'max:5020'],
        ];
    }


    public function validatedData(): array
    {
        return array_merge($this->validated(), [
            'owned_id'   => $this->header('X-User-ID'),
            'created_by' => $this->header('X-Username'),
            'updated_by' => $this->header('X-Username'),
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => 'Invalid input. Please check your data.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}

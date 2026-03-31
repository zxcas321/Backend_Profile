<?php

namespace App\Http\Requests\Supporting;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreSupportingProfessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $decoded = Sqids::rec_decode_ids_in_list($this->all());
        $this->merge($decoded);
    }

    public function rules(): array
    {
        return [
            'details' => ['required', 'array', 'min:1'],

            'details.*.lang' => ['required', 'in:id,en'],
            'details.*.title' => ['required', 'string', 'max:255'],
            'details.*.description' => ['required', 'string'],
        ];
    }

    /**
     * Data FINAL yang dipakai Service
     */
    public function validatedData(): array
    {
        return array_merge($this->validated(), [
            'owned_id'   => $this->header('X-User-ID'),
            'created_by'=> $this->header('X-Username'),
            'updated_by'=> $this->header('X-Username'),
        ]);
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => 'Invalid input. Please check your data.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}

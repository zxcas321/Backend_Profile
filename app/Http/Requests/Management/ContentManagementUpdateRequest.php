<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContentManagementUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'details'                  => ['required', 'array', 'min:1'],

            'details.*.id'             => ['required', 'integer', 'exists:content_managements,id'],
            'details.*.lang'           => ['required', 'in:id,en'],
            'details.*.name'           => ['required', 'string', 'max:255'],
            'details.*.position'       => ['required', 'string', 'max:255'],
            'details.*.description'    => ['required', 'string'],
            'details.*.type'           => ['required', 'string'],
            'details.*.sequence_number'=> ['required', 'integer'],
            'details.*.start_period'   => ['required', 'integer'],
            'details.*.end_period'     => ['nullable', 'integer'],
            'details.*.photo'          => ['nullable', 'image', 'max:5020'],
        ];
    }

    public function validatedData(): array
    {
        $validated = $this->validated();

        $validated['details'] = array_values($validated['details']);
        $validated['updated_by'] = $this->header('X-Username');

        return $validated;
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
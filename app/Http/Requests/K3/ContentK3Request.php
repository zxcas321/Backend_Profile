<?php

namespace App\Http\Requests\K3;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContentK3Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $decoded = Sqids::rec_decode_ids_in_list($this->all());
        $this->merge($decoded);
    }

public function rules(): array
{
    return [
        'details'                   => ['required', 'array', 'min:1'],
        'details.*.lang'            => ['required', 'string', 'in:id,en'],
        'details.*.name'            => ['required', 'string', 'max:255'],
        'details.*.pdf_file'        => ['nullable', 'file'],
        'details.*.is_published'    => ['required', 'boolean'],
        'details.*.published_at'    => ['nullable', 'date'],
        'details.*.sequence_number' => ['required', 'integer'],
    ];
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

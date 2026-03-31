<?php

namespace App\Http\Requests\Investor;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class InvestorCategoryRequest extends FormRequest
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
            'parent_id' => 'sometimes|nullable|exists:investor_categories,id',
            'lang' => 'required|string',
            'title' => 'required|string|max:255',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Invalid input. Please check your data.'
        ], 422));
    }
}

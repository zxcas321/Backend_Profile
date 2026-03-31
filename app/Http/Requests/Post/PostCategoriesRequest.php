<?php

namespace App\Http\Requests\Post;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PostCategoriesRequest extends FormRequest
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
            'lang' => ['required', 'string'],
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('post_categories')
                    ->where(fn ($q) => $q->where('lang', $this->lang))
            ],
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

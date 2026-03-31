<?php

namespace App\Http\Requests\Post;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_published' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],

            'details.*.lang' => ['required', 'string'],
            'details.*.title' => ['required', 'string'],
            'details.*.slug'  => ['required', 'string'],
            'details.*.body'  => ['required', 'string'],
            'details.*.banner' => ['nullable', 'image', 'max:2048'],
            'details.*.post_category_id' => 'required|integer|exists:post_categories,id',
        ];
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

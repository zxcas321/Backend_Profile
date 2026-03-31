<?php

namespace App\Http\Requests\Page;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pageId = $this->route('page')?->id;

        return [
            'title'     => ['required', 'string', 'max:255'],
            'slug'      => ['required', 'string', 'max:255', 'unique:pages,slug,' . $pageId],
            'status'    => ['required', 'in:draft,published'],
            'parent_id' => ['nullable', 'exists:pages,id'],
            'order'     => ['nullable', 'integer'],
            'owner_id'  => ['nullable', 'exists:users,id'],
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
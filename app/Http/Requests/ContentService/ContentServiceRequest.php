<?php

namespace App\Http\Requests\ContentService;

use App\Models\ContentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContentServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $details = collect($this->details)->map(function ($item) {

            if (
                !isset($item['parent_id']) ||
                $item['parent_id'] === '' ||
                $item['parent_id'] === 'null'
            ) {
                $item['parent_id'] = null;
            }

            return $item;
        });

        $this->merge([
            'details' => $details->toArray()
        ]);
    }

    public function rules(): array
    {
        return [
            'details' => 'required|array|min:1',

            'details.*.lang' => 'required|in:id,en',
            'details.*.category' => 'required|string',
            'details.*.title' => 'required|string|max:255',
            'details.*.description' => 'required|string',
            'details.*.parent_id' => 'nullable|exists:content_service,id',
        ];
    }
    
    protected function failedValidation(Validator $validator)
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




<?php

namespace App\Http\Requests\Page;

use App\Rules\ExistsEncodeId;
use App\Rules\ImageOrUrl;
use Illuminate\Foundation\Http\FormRequest;

class PageUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'parent_id' => ['nullable', 'integer', 'exists:pages,id'],
            'sequence_number' => 'required|integer',
            'banner' => ['nullable', 'image', 'max:2048'],
            'details' => 'required|array',
            'details.*.lang' => 'required|string|max:10',
            'details.*.title' => 'required|string|max:255',
            'details.*.subtitle' => 'required|string',
        ];
    }
}

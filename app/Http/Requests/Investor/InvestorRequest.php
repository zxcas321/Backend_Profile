<?php

namespace App\Http\Requests\Investor;

use App\Facades\Sqids;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class InvestorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $details = $this->input('details', []);

        foreach ($details as $i => $detail) {

            $decoded = Sqids::rec_decode_ids_in_list($detail);

            // Preserve file instances
            $decoded['file_url']  = $this->file("details.$i.file_url");
            $decoded['cover_url'] = $this->file("details.$i.cover_url");

            $details[$i] = $decoded;
        }

        $this->merge(['details' => $details]);
    }

    public function rules(): array
    {
        return [
            'details'                        => ['required','array','min:1'],
            'details.*.investor_category_id' => ['required','exists:investor_categories,id'],
            'details.*.lang'                 => ['required','string','in:id,en'],
            'details.*.title'                => ['required','string','max:255'],
            'details.*.description'          => ['nullable','string'],
            'details.*.published_year'       => ['nullable','digits:4'],
            'details.*.file_url'             => ['nullable', 'file'],
            'details.*.cover_url'            => ['nullable','image','max:2048'],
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

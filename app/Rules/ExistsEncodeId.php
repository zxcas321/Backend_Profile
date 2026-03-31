<?php

namespace App\Rules;

use App\Services\SqidsService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class ExistsEncodeId implements ValidationRule
{
    public function __construct(
        protected string $table,
    ){}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $id = (new SqidsService())->decode($value);
        $exists = DB::table($this->table)->where('id', $id)->exists();

        if (! $exists) {
            $fail('The selected :attribute is invalid.');
        }
    }
}

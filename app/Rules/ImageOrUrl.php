<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageOrUrl implements ValidationRule
{
    public function __construct(
        public ?int $maxSizeInBytes = null
    ){}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $error_message = "The $attribute must be a valid URL or image file (jpg, jpeg, png, gif, 'webp).";

        if ($value instanceof UploadedFile) {
            if (!in_array($value->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $fail($error_message);
            }

            if ($this->maxSizeInBytes !== null && $value->getSize() > $this->maxSizeInBytes) {
                $readableSize = $this->maxSizeInBytes / 1024 / 1024;
                $fail("The $attribute must not be greater than {$readableSize}MB.");
            }
        } else if (!Str::isUrl($value)) {
            $fail($error_message);
        }
    }
}

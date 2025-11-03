<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;

class NoForbiddenWords implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $forbidden = ['test', 'spam', 'xxx']; // ví dụ: danh sách từ cấm
        $lower = mb_strtolower((string)$value, 'UTF-8');
        foreach ($forbidden as $w) {
            if (str_contains($lower, $w)) {


                return false;
            }
        }
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Trường :attribute chứa từ không được phép: "';
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void {}
}

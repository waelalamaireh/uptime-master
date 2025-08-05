<?php

namespace App\Rules;

use App\Models\Website;
use Exception;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

class ValidWebsite implements Rule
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
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        try {
            Http::withOptions(['verify' => false])->timeout(Website::CHECK_TIMEOUT)->get($value);
        } catch (Exception $e) {
            return false;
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
        return trans('validation.valid_website');
    }
}

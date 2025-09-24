<?php

namespace App\Rules\Bling;

use App\Integrations\Bling\BlingIntegration;
use Illuminate\Contracts\Validation\Rule;

class BlingApiKeyRule implements Rule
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
    public function passes($attribute, $value)
    {
        if (empty($value))
            return false;

        return BlingIntegration::getValidateApiKey($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.custom.bling_api_key');
    }
}

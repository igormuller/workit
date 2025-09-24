<?php

use App\Rules\Bling\BlingApiKeyRule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('api-key', function () {
    $validator = Validator::make(
        [
            'apiKey' => '123456'
        ],
        [
            'apiKey' => [new BlingApiKeyRule]
        ]
    );

    dd($validator->getMessageBag());
});
<?php

namespace App\Integrations\ViaCep;

use Illuminate\Support\Facades\Http;

class ViaCepIntegration
{

    /**
     * Function get address by zip code
     * 
     * @param string $zip_code
     * @return ?array
     */
    public static function getAddressByZipCode(string $zipCode): ?array
    {
        $response = Http::get(ViaCepEnum::getUrlCep($zipCode));

        return scaffoldPrepareData($response->json(), ViaCepEnum::scaffolds());
    }
}
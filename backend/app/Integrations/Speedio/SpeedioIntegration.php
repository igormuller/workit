<?php

namespace App\Integrations\Speedio;

use Illuminate\Support\Facades\Http;

class SpeedioIntegration
{
    /**
     * Function integrgation get consulting cnpj
     * 
     * @param string $cnpj
     * @return array | null
     */
    public static function consultingCnpj(string $cnpj): ?array
    {
        $response = Http::get(SpeedioEnum::getUrlPublicCnpj(), ['cnpj' => $cnpj]);
        return $response->json();
    }

}
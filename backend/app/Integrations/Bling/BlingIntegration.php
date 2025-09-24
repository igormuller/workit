<?php

namespace App\Integrations\Bling;

use App\Models\LogBling;
use Exception;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

class BlingIntegration
{
    /**
     * Function get list products by page
     * 
     * @param string $apiKey
     * @param int $page
     * @return array
     */
    public static function getProductsByPage(string $apiKey, int $company_id, int $page = 1, array $filters = []): array
    {
        $response = Http::get(
            BlingEnum::getUrlProductsByPage($page), 
            [
                'apikey' => $apiKey, 
                'filters' => implode(';', $filters)
            ]
        );

        LogBling::create([
            "company_id" => $company_id,
            "route" => BlingEnum::ROUTE_PRODUCT,
            "url" => json_encode([
                "url" => BlingEnum::getUrlProductsByPage($page),
                "apikey" => $apiKey,
                "filters" => implode(';', $filters)
            ]),
            "response_body" => json_encode($response->json())
        ]);

        return $response->json('retorno');
    }

    /**
     * Function get validate api key
     * 
     * @param string $apiKey
     * @return bool
     */
    public static function getValidateApiKey(string $apiKey): bool
    {
        $response = Http::get(
            BlingEnum::getUrlValidationApiKey(), 
            [
                'apikey' => $apiKey
            ]
        );

        return $response->ok();
    }
}
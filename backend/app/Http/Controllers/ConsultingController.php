<?php

namespace App\Http\Controllers;

use App\Integrations\ViaCep\ViaCepIntegration;
use App\Rules\Bling\BlingApiKeyRule;
use App\Services\Documents\CnpjService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ConsultingController extends Controller
{
    /**
     * Registerfunction
     *
     * @return JsonResponse
     */
    public function getDataByCNPJ($cnpj): JsonResponse
    {
        try {
            $integrationResponse = CnpjService::consulting($cnpj);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage() ], Response::HTTP_BAD_REQUEST);
        }

        return response()->json($integrationResponse);
    }

    /**
     * Registerfunction
     *
     * @return JsonResponse
     */
    public function getDataByCEP($zip_code): JsonResponse
    {
        try {
            $integrationResponse = ViaCepIntegration::getAddressByZipCode($zip_code);
            if (empty($integrationResponse))
                throw new Exception("CEP não encontrado");

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage() ], Response::HTTP_BAD_REQUEST);
        }

        return response()->json($integrationResponse);
    }
    /**
     * Registerfunction
     *
     * @return JsonResponse
     */
    public function validateApiKey($key): JsonResponse
    {   
        try {
            $apiKeyRule = New BlingApiKeyRule;
            $integrationResponse =  $apiKeyRule->passes('apikey',$key);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage() ], Response::HTTP_BAD_REQUEST);
        }

        return response()->json($integrationResponse);
    }
}

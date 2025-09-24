<?php

namespace App\Services\Documents\Scaffolds;

enum CnpjServiceScaffold
{
    /**
     * Function scaffold from speedio integration to model cnpj
     * 
     * @return array
     */
    public static function speedioToModelCnpj(): array
    {
        return [
            'cnpj' => 'CNPJ',
            'company_name' => 'RAZAO SOCIAL',
            'fantasy_name' => 'NOME FANTASIA',
            'status' => 'STATUS',
            'email' => 'EMAIL',
            'open_date' => 'DATA ABERTURA',
            'zipcode' => 'CEP',
            'state' => 'UF',
            'city' => 'MUNICIPIO',
            'district' => 'BAIRRO',
            'type_street' => 'TIPO LOGRADOURO',
            'street' => 'LOGRADOURO',
            'number' => 'NUMERO',
            'complement' => 'COMPLEMENTO',
            'ddd' => 'DDD',
            'phone' => 'TELEFONE',
        ];
    }
}
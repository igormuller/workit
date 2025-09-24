<?php

namespace App\Integrations\ViaCep;

enum ViaCepEnum
{
    /**
     * @var string URL_GET_CEP
     */
    const URL_GET_CEP = 'https://viacep.com.br/ws/#ZIPCODE#/json/';

    /**
     * Function get url zip codes
     * 
     * @param string $zipcode
     * @return string
     */
    public static function getUrlCep(string $zipcode): string
    {
        return preg_replace(
            ['/#ZIPCODE#/'],
            [$zipcode],
            self::URL_GET_CEP
        );
    }

    /**
     * Function get list scaffold
     * 
     * @return array
     */
    public static function scaffolds(): array
    {
        return [
            'zipcode' => 'cep',
            'street' => 'logradouro',
            'complement' => 'complemento',
            'district' => 'bairro',
            'city' => 'localidade',
            'state' => 'uf',
        ];
    }
}
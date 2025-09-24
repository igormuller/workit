<?php

namespace App\Integrations\Speedio;

enum SpeedioEnum
{
    /**
     * @var string URL_PUBLIC_CNPJ
     */
    const URL_PUBLIC_CNPJ = 'https://api-publica.speedio.com.br/buscarcnpj';

    /**
     * Function get url public cnpj
     * 
     * @return string
     */
    public static function getUrlPublicCnpj(): string
    {
        return self::URL_PUBLIC_CNPJ;
    }
}
<?php

namespace App\Integrations\Bling;

enum BlingEnum
{
    /**
     * URL get validation Api Key
     * 
     * @var string URL_VALIDATION_API_KEY
     */
    const URL_VALIDATION_API_KEY = 'https://bling.com.br/Api/v2/produtos/json/';

    /**
     * URL get list produts
     * 
     * @var string URL_GET_PRODUTOS
     */
    const URL_GET_PRODUTOS_BY_PAGE = 'https://bling.com.br/Api/v2/produtos/page=#PAGE#/json/';

    /**
     * Type product
     * s
     * @var string
     */
    const ROUTE_PRODUCT = 'product';

    /**
     * Type product
     * s
     * @var string
     */
    const ROUTE_REQUEST = 'request';

    /**
     * Type product
     * s
     * @var string
     */
    const ROUTE_DELETE_REQUEST = 'delete_request';

    /**
     * Function get url produts list by page
     * 
     * @param int $page
     * @return string
     */
    public static function getUrlProductsByPage(int $page): string
    {
        return preg_replace(
            ['/#PAGE#/'],
            [$page],
            self::URL_GET_PRODUTOS_BY_PAGE
        );
    }

    /**
     * Function get url validation
     * 
     * @return string
     */
    public static function getUrlValidationApiKey(): string
    {
        return self::URL_VALIDATION_API_KEY;
    }
}
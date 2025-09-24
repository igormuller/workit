<?php

namespace App\Services\Scaffolds;

abstract class ProductReportScaffold
{

    public static function product()
    {
        return [
            'bling_id' => 'id',
            'code' => 'codigo',
            'description' => 'descricao',
            'brand' => 'marca',
        ];
    }

    public static function category()
    {
        return [
            'code' => 'id',
            'description' => 'descricao',
        ];
    }
    
}
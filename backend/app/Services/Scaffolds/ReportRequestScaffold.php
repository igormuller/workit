<?php

namespace App\Services\Scaffolds;

abstract class ReportRequestScaffold
{
    // const REPORT_REQUEST_numeroPedidoLoja = 'store_order_number';
    // const REPORT_REQUEST_ = 'seller';
    // const REPORT_REQUEST_ = 'freight_value';
    // const REPORT_REQUEST_ = 'dicount';
    // const REPORT_REQUEST_ = 'total_products';
    // const REPORT_REQUEST_ = 'total_sale';
    // const REPORT_REQUEST_ = 'number';
    // const REPORT_REQUEST_ = 'date';
    // const REPORT_REQUEST_ = 'expected_date';
    // const REPORT_REQUEST_ = 'situration';
    // const REPORT_REQUEST_ = 'store';
    // const REPORT_REQUEST_ = 'type_integration';
    // const REPORT_REQUEST_ = 'observations';
    // const REPORT_REQUEST_ = 'internal_observations';

    public static function request()
    {
        return [
            'store_order_number' => 'numeroPedidoLoja',
            'seller' => 'vendedor',
            'freight_value' => 'valorfrete',
            'discount' => 'desconto',
            'total_products' => 'totalprodutos',
            'total_sale' => 'totalvenda',
            'number' => 'numero',
            'date' => 'data',
            'expected_date' => 'dataPrevista',
            'situation' => 'situacao',
            'store' => 'loja',
            'type_integration' => 'tipoIntegracao',
            'observations' => 'observacoes',
            'internal_observations' => 'observacaointerna',
        ];
    }

    public static function customer()
    {
        return [
            'code' => 'id',
            'name' => 'nome',
            'owner_code' => 'cnpj',
            'state_code' => 'ie',
            'general_registration' => 'rg',
            'street' => 'endereco',
            'number' => 'numero',
            'complement' => 'complemento',
            'city' => 'cidade',
            'district' => 'bairro',
            'zip_code' => 'cep',
            'state' => 'uf',
            'email' => 'email',
            'mobile' => 'celular',
            'phone' => 'fone',
        ];
    }

    public static function invoice()
    {
        return [
            'serie' => 'serie',
            'number' => 'numero',
            'inssuance_date' => 'dataEmissao',
            'situation' => 'situacao',
            'accessKey' => 'chaveAcesso',
            'invoice_value' => 'valorNota',
        ];
    }

    public static function transport()
    {
        return [
            'shipping_company_name' => 'transportadora',
            'owner_code' => 'cnpj',
            'type_freight' => 'tipo_frete',
        ];
    }

    public static function volume()
    {
        return [
            'code' => 'id',
            'service_code' => 'idServico',
            'service' => 'servico',
            'tracking_code' => 'codigoRastreamento',
            'departure_code' => 'codigoSaida',
            'expected_delivery_time' => 'prazoEntregaPrevisto',
            'estimated_freight_value' => 'valorFretePrevisto',
            'declared_value' => 'valorDeclarado',
            'tracking_url' => 'urlRastreamento',
        ];
    }

    public static function shippingVolume()
    {
        return [
            'number' => 'numero',
            'create_date' => 'dataCriacao',
        ];
    }

    public static function dimensionVolume()
    {
        return [
            'weight' => 'peso',
            'height' => 'altura',
            'width' => 'largura',
            'length' => 'comprimento',
            'diameter' => 'diamentro',
        ];
    }

    public static function transportAddress()
    {
        return [
            'name' => 'nome',
            'street' => 'endereco',
            'number' => 'numero',
            'complement' => 'complemento',
            'city' => 'cidade',
            'district' => 'bairro',
            'zip_code' => 'cep',
            'state' => 'uf',
        ];
    }

    public static function item()
    {
        return [
            'code' => 'codigo',
            'description' => 'descricao',
            'quantity' => 'quantidade',
            'value_unity' => 'valorunidade',
            'price_cost' => 'precocusto',
            'discount_item' => 'descontoItem',
            'unity' => 'un',
            'gross_weight' => 'pesoBruto',
            'width' => 'largura',
            'height' => 'altura',
            'depth' => 'profundidade',
            'unit_measure' => 'unidadeMedida',
            'detailed_description' => 'descricaoDetalhada',
        ];
    }

    public static function installment()
    {
        return [
            'release_code' => 'idLancamento',
            'value' => 'valor',
            'due_date' => 'dataVencimento',
            'observation' => 'obs',
            'destination' => 'destino',
        ];
    }

    public static function formPayment()
    {
        return [
            'code' => 'id',
            'description' => 'descricao',
            'tax_code' => 'codigoFiscal',
        ];
    }
    
}
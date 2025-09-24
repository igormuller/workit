<?php

namespace App\Services;

use App\Models\LogBling;
use App\Models\Reports\ProductCategory;
use App\Models\Reports\ProductReport;
use App\Services\Scaffolds\ProductReportScaffold;
use Illuminate\Support\Facades\Http;

class BlingProductService
{

    private $company_id;

    public function setCompanyId(Int $company_id)
    {
        $this->company_id = $company_id;
    }

    public function getData(String $token, String $code, String $filters = '')
    {
        $url = "https://bling.com.br/Api/v2/produto/$code/json/";
        $response = Http::get($url, ['apikey' => $token, 'filters' => $filters]);

        $url_data = [
            "url" => $url,
            "apikey" => $token,
            "filters" => $filters
        ];

        LogBling::create([
            "company_id" => $this->company_id,
            "route" => "product",
            "url" => json_encode($url_data),
            "response_body" => json_encode($response->json())
        ]);
        
        return $response->json('retorno');
    }

    private function prepareData(Array $data, Array $scaffold) : Array
    {
        $model = [];
        foreach ($scaffold as $key => $value) {
            if (key_exists($value, $data)) {
                $model[$key] = empty($data[$value]) ? null : $data[$value];
            }
        }

        return $model;
    }

    public function processProductsData(array $data)
    {
        $category = $this->createCategories($data['produtos'][0]['produto']['categoria']);
        $product = $this->createProducts($data['produtos'][0]['produto'], $category);

        return $product;
    }
    
    private function createCategories(array $data): ProductCategory
    {
        $category = $this->prepareData($data, ProductReportScaffold::category());

        $category['company_id'] = $this->company_id;

        return ProductCategory::updateOrCreate(
            [
                'company_id' => $this->company_id,
                'code' => $category['code']
            ], 
            $category
        );
    }
    
    private function createProducts(array $data, ProductCategory $category)
    {
        $product = $this->prepareData($data, ProductReportScaffold::product());
        $product = ProductReport::updateOrCreate([
            'code' => $product['code'],
            'company_id' => $this->company_id,
        ],[
            'bling_id' => $product['bling_id'],
            'code' => $product['code'] ?? null,
            'description' => $product['description'],
            'brand' => $product['brand'] ?? null,
            'category_id' => $category->id,
        ]);

        return $product;
    }

    public function prepareDataProduct(array $data): array
    {
        $product = $this->prepareData(
            $data,
            ProductReportScaffold::product()
        );

        $category = $this->createCategories($data['categoria']);

        $product['company_id'] = $this->company_id;
        $product['category_id'] = $category->id;

        return $product;
    }

    /**
     * Function update or create product
     * 
     * @param array $productData
     */
    public function updateOrCreateProduct(array $productData): ProductReport
    {
        $filter = [
            'code' => $productData['code'],
            'company_id' => $this->company_id
        ];

        return ProductReport::updateOrCreate(
            $filter, 
            $productData
        );
    }
    
}

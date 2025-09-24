<?php

namespace App\Services;

use App\Models\Company;
use App\Models\LogBling;
use App\Models\Reports\ProductReport;
use App\Models\Reports\ReportCustomer;
use App\Models\Reports\ReportDimensionVolume;
use App\Models\Reports\ReportFormPayment;
use App\Models\Reports\ReportInstallment;
use App\Models\Reports\ReportInvoice;
use App\Models\Reports\ReportRequest;
use App\Models\Reports\ReportRequestItem;
use App\Models\Reports\ReportShippingVolume;
use App\Models\Reports\ReportTransport;
use App\Models\Reports\ReportTransportAddress;
use App\Models\Reports\ReportVolume;
use App\Services\Scaffolds\ReportRequestScaffold;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BlingRequestService
{

    private $company_id;

    public function setCompanyId(Int $company_id)
    {
        $this->company_id = $company_id;
    }

    public function getData(String $page, String $token, String $filters = '')
    {
        $url = "https://bling.com.br/Api/v2/pedidos/page=$page/json/";
        $response = Http::get($url, ['apikey' => $token, 'filters' => $filters]);

        $url_data = [
            "url" => $url,
            "apikey" => $token,
            "filters" => $filters
        ];

        LogBling::create([
            "company_id" => $this->company_id,
            "route" => "request",
            "url" => json_encode($url_data),
            "response_body" => json_encode($response->json())
        ]);
        
        return $response->json('retorno');
    }

    public function processDataRequest(array $data)
    {
        // dd($data);
        $customer = $this->createCustomer($data);
        $request = $this->createRequest($data, $customer->id);
        $this->createInvoice($data, $request->id);
        $transportAddress = $this->createTransportAddress($data);
        $transport = $this->createTransport($data, $request->id, $transportAddress->id ?? null);
        $this->createVolumes($data, $transport->id);
        $this->createItem($data, $request->id);
        $this->createFormPayment($data, $request->id);
        // Não tem o pagamento com categoria
    }

    private function prepareData(array $data, array $sceffold): array
    {
        $floatTypes = ['desconto', 'descontoItem'];
        $model = [];
        foreach ($sceffold as $key => $value) {
            if (key_exists($value, $data)) {
                $model[$key] = empty($data[$value]) ? null : $data[$value];
                if (in_array($value, $floatTypes)) {
                    $model[$key] = Str::replace('%', '', Str::replace(',', '.', Str::replace('.', '', $data[$value])));
                }
            }
        }
        return $model;
    }

    private function createCustomer(array $data): ReportCustomer
    {
        $customer = $this->prepareData($data['cliente'], ReportRequestScaffold::customer());
        $customer['company_id'] = $this->company_id;
        $customer = ReportCustomer::updateOrCreate(
            ['company_id' => $customer['company_id'], 'owner_code' => $customer['owner_code']],
            $customer
        );
        return $customer;
    }

    private function createRequest(array $data, Int $customer_id): ReportRequest
    {
        $request = $this->prepareData($data, ReportRequestScaffold::request());
        $request['company_id'] = $this->company_id;
        $request['report_customer_id'] = $customer_id;
        $filter = ['company_id' => $this->company_id, 'report_customer_id' => $customer_id, 'number' => $request['number']];
        $deleteAllRequest = ReportRequest::where($filter)->delete();
        $request = ReportRequest::create($request);

        return $request;
    }

    private function createInvoice(array $data, Int $request_id): ?ReportInvoice
    {
        if (empty($data['nota'])) return null;

        $invoice = $this->prepareData($data['nota'], ReportRequestScaffold::invoice());
        $invoice['company_id'] = $this->company_id;
        $invoice['report_request_id'] = $request_id;
        $invoice = ReportInvoice::updateOrCreate(
            ['report_request_id' => $invoice['report_request_id'], 'serie' => $invoice['serie'], 'number' => $invoice['number']],
            $invoice
        );

        return $invoice;
    }

    private function createTransportAddress(array $data): ?ReportTransportAddress
    {
        if (empty($data['transporte']['enderecoEntrega'])) return null;

        $transportAddress = $this->prepareData($data['transporte']['enderecoEntrega'], ReportRequestScaffold::transportAddress());
        $transportAddress['company_id'] = $this->company_id;
        $transportAddress = ReportTransportAddress::updateOrCreate(
            ['company_id' => $this->company_id, 'name' => $transportAddress['name']],
            $transportAddress
        );

        return $transportAddress;
    }

    private function createTransport(array $data, Int $request_id, ?Int $transportAddress_id): ReportTransport
    {
        $transport = $this->prepareData($data['transporte'], ReportRequestScaffold::transport());
        $transport['company_id'] = $this->company_id;
        $transport['report_request_id'] = $request_id;
        $transport['report_transport_address_id'] = $transportAddress_id;
        $transport = ReportTransport::updateOrCreate(
            ['company_id' => $transport['company_id'], 'report_request_id' => $transport['report_request_id'], 'report_transport_address_id' => $transport['report_transport_address_id']],
            $transport
        );

        return $transport;
    }

    private function createVolumes(array $data, Int $transport_id)
    {
        if (empty($data['transporte']['volumes'])) return null;

        $data = $data['transporte']['volumes'];
        foreach ($data as $volume) {
            $shippingVolume = !empty($volume['volume']['remessa']) ?
                $this->createShippingVolume($volume['volume']['remessa']) :
                null;

            $dimensionVolume = $this->createDimensionVolume($volume['volume']['dimensoes']);

            $volume = $this->prepareData($data, ReportRequestScaffold::volume());
            $volume['company_id'] = $this->company_id;
            $volume['report_transport_id'] = $transport_id;
            $volume['report_shipping_volume_id'] = $shippingVolume->id ?? null;
            $volume['report_dimension_volume_id'] = $dimensionVolume->id;
            $volume = ReportVolume::updateOrCreate(
                ['company_id' => $volume['company_id'], 'report_transport_id' => $volume['report_transport_id']],
                $volume
            );
        }
    }

    private function createDimensionVolume(array $data): ReportDimensionVolume
    {
        $dimensionVolume = $this->prepareData($data, ReportRequestScaffold::dimensionVolume());
        $dimensionVolume['company_id'] = $this->company_id;
        $dimensionVolume = ReportDimensionVolume::create($dimensionVolume);
        return $dimensionVolume;
    }

    private function createShippingVolume(array $data): ReportShippingVolume
    {
        $shippingVolume = $this->prepareData($data, ReportRequestScaffold::shippingVolume());
        $shippingVolume['company_id'] = $this->company_id;
        $shippingVolume = ReportShippingVolume::updateOrCreate(
            ['company_id' => $shippingVolume['company_id'], 'number' => $shippingVolume['number']],
            $shippingVolume
        );

        return $shippingVolume;
    }

    private function createItem(array $data, Int $request_id): void
    {
        $blingProductService = new BlingProductService();
        $data = $data['itens'] ?? [];
        
        ReportRequestItem::where('report_request_id', $request_id)
            ->where('company_id', $this->company_id)
            ->delete();
            
        foreach ($data as $item) {

            $itemData = $this->prepareData($item['item'], ReportRequestScaffold::item());
            $company = Company::find($this->company_id);
            if(isset($itemData['code'])) {
                $product = ProductReport::where('code', $itemData['code'])->first();
                if (empty($product)) {
                    $blingProductService->setCompanyId($company->id);
                    $productData = $blingProductService->getData($company->apiKey, $itemData['code']);
                    if (!array_key_exists('erros', $productData)) {
                        try {
                            $product = $blingProductService->processProductsData($productData);
                        } catch (Exception $e) {
                            throw new Exception(json_encode($productData). ' message: '. $e->getMessage(). " item: " .json_encode($itemData));
                        }
                    }
                }
                $itemData['products_report_id'] = $product->id ?? null;
            }
            
            $itemData['company_id'] = $this->company_id;
            $itemData['report_request_id'] = $request_id;            
            $itemData = ReportRequestItem::create($itemData);
        }
    }

    private function createFormPayment(array $data, Int $request_id)
    {
        $data = $data['parcelas'] ?? [];
        foreach ($data as $parcela) {
            $formPayment = $this->prepareData($parcela['parcela']['forma_pagamento'], ReportRequestScaffold::formPayment());
            $formPayment['company_id'] = $this->company_id;
            $formPayment = ReportFormPayment::updateOrCreate(
                ['company_id' => $formPayment['company_id'], 'code' => $formPayment['code']],
                $formPayment
            );

            $this->createInstallment($parcela['parcela'], $request_id, $formPayment->id);
        }
    }

    private function createInstallment(array $data, Int $request_id, Int $formPayment_id)
    {
        $installmentData = $this->prepareData($data, ReportRequestScaffold::installment());
        $installmentData['company_id'] = $this->company_id;
        $installmentData['report_request_id'] = $request_id;
        $installmentData['report_form_payment_id'] = $formPayment_id;
        $installmentData = ReportInstallment::updateOrCreate(
            ['company_id' => $installmentData['company_id'], 'report_request_id' => $installmentData['report_request_id'], 'report_form_payment_id' => $installmentData['report_form_payment_id']],
            $installmentData
        );
    }
}

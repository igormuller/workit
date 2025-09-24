<?php

namespace App\Services;

use App\Models\Reports\ReportRequest;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BlingRequestDeleteService
{

    const NUMBER_MAX_DELETE = 30;

    private $company_id;

    public function setCompanyId(Int $company_id)
    {
        $this->company_id = $company_id;
    }

    public function getData(String $page, String $token)
    {
        $url = "https://bling.com.br/Api/v2/pedidos/page=$page/json/";
        $response = Http::get($url, ['apikey' => $token]);        
        return $response->collect('retorno');
    }

    public function processDataDelete($requestExists)
    {
        $requestDelete = ReportRequest::where('company_id', $this->company_id)->whereNotIn('number', $requestExists->toArray())->get();
        if ($requestDelete->count() > self::NUMBER_MAX_DELETE) {
            Log::channel('bling')->warning("Company_id: ".$this->company_id." - remoção dos pedidos número muito alto de deleção, por segurança bloqueamos mais de 10 deleções, foi solicitado ".$requestDelete->count());    
            throw new Exception("Número alto de deleção, possível erro");
        }
        Log::channel('bling')->info("Company_id: ".$this->company_id." - remoção dos pedidos ".json_encode($requestDelete->pluck('number')));
        foreach ($requestDelete as $request) {
            $this->deleteRequest($request);
        }
    }

    private function deleteRequest(ReportRequest $reportRequest)
    {
        $reportRequest->report_installments()->delete();
        $reportRequest->report_invoices()->delete();
        $reportRequest->report_request_items()->delete();
        foreach ($reportRequest->report_transports as $transport) {
            $transport->report_volumes()->delete();
            $transport->delete();
        }
        $reportRequest->delete();
    }
}

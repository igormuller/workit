<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequestGet;
use App\Jobs\CaptureEndOfFileOnBling;
use App\Jobs\CaptureLastRequestBling;
use App\Models\Company;
use App\Services\BlingRequestService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BlingController extends Controller
{
    public function forceEndOfFileRequest(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'page' => 'nullable|integer'
        ]);
        $company = Company::find($request->company_id);
        $page = $request->page ?? 1;
        CaptureEndOfFileOnBling::dispatch($company, $page);
    }

    public function forceLastRequest(ReportRequestGet $request)
    {
        $company = Company::find($request->company_id);
        CaptureLastRequestBling::dispatch($company, $request->page);
        return;
        Log::channel('bling')->info("Start Job: " . $company->id . " - " . $company->name);
        $page = $request->page;
        $stop = false;
        $serviceBling = new BlingRequestService();
        $serviceBling->setCompanyId($company->id);
        while (!$stop) {
            $traffic = $company->traffics_company->where('task', 'request')->first();
            $searchStart = Carbon::parse($traffic->last_search_at)->format('d/m/Y');
            $searchEnd = Carbon::now()->format('d/m/Y');
            $filter = "dataAlteracao[" . $searchStart . "TO" . $searchEnd . "]";
            $data = $serviceBling->getData($page, $company->apiKey, $filter);
            Log::channel('bling')->error("Company: " . $company->id . " - " . $company->company_name . ", (cod. " . $page . ")");

            if (array_key_exists('erros', $data)) {
                foreach ($data['erros'] as $error) {
                    foreach ($error as $erro) {
                        Log::channel('bling')->error("Company: " . $company->id . " - " . $company->company_name . ", (cod. " . $erro['cod'] . ") - " . $erro['msg']);
                    }
                }
                $stop = true;
            }
            if (!$stop) {
                foreach ($data['pedidos'] as $reportRequest) {
                    $serviceBling->processDataRequest($reportRequest['pedido']);
                }
            }

            $stop = true;
            $page++;
        }
    }

   
}

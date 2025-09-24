<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\BlingRequestService;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CaptureLastRequestBling implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $company;
    protected $page;

    public $tries = 1;
    public $timeout = 3600;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Company $company, Int $page = 1)
    {
        $this->company = $company;
        $this->page = $page;
    }

    public function uniqueId()
    {
        return $this->company->id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(BlingRequestService $serviceBling)
    {
        Log::channel('bling')->info("Start Job Last Request: ".$this->company->id." - ".$this->company->company_name);

        $page= $this->page;
        $stop = false;
        $serviceBling->setCompanyId($this->company->id);

        $traffic = $this->company->traffics_company->where('task', 'request')->first();
        $traffic->in_search = true;
        $traffic->save();
        
        $filter = '';
        if (!empty($traffic->last_search_at)) {
            $searchStart = Carbon::parse($traffic->last_search_at)->addMinutes(-2)->format('d/m/YH:i:s');
            $searchEnd = Carbon::now()->format('d/m/YH:i:s');
            $filter = "dataAlteracao[".$searchStart."TO".$searchEnd."]";
        }

        try {
            while (!$stop) {
                $data = $serviceBling->getData($page, $this->company->apiKey, $filter);

                if (empty($data)) {
                    Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", Mensagem retornou vazia com o filter: ". $filter);
                    $stop = true;
                }
                
                if (!empty($data) && array_key_exists('erros', $data)) {
                    foreach ($data['erros'] as $error) {
                        if (!empty($error['cod'])) {
                            Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", (cod. ".$error['cod'].") - ".$error['msg']);
                            if ($error['cod'] == '16') //Empresa inativa
                                throw new Exception("Empresa inativada");
                        } else {
                            foreach ($error as $erro) {
                                Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", (cod. ".$erro['cod'].") - ".$erro['msg']);
                                if ($erro['cod'] == "18") {
                                    sleep(30);
                                    continue;
                                }
                            }
                        }
                    }
                    $stop = true;
                }

                if (!$stop) {
                    Log::channel('bling')->info("Company: ".$this->company->id." - ".$this->company->company_name.", page: ".$page);
                    foreach ($data['pedidos'] as $reportRequest) {
                        $serviceBling->processDataRequest($reportRequest['pedido']);
                    }
                }

                $page++;
            }

            $traffic->in_search = false;
            $traffic->last_search_at = Carbon::now();
            $traffic->save();

        } catch (Exception $exception) {
            $stop = true;
            $traffic->in_search = false;
            $traffic->save();
            Log::channel('bling')->error($exception);
        }
    }

    public function failed($exception = null)
    {
        Log::channel('bling')->error($exception);
    }
}

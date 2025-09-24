<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\BlingRequestService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CaptureEndOfFileOnBling implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    public $timeout = 3600;

    protected $company;
    protected $page;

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

    // public function uniqueId()
    // {
    //     return $this->company->id;
    // }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(BlingRequestService $serviceBling)
    {
        Log::channel('bling')->info("Start Job: ".$this->company->id." - ".$this->company->company_name);

        $page= $this->page;
        $stop = false;
        $serviceBling->setCompanyId($this->company->id);
        while (!$stop) {
            try {
                $data = $serviceBling->getData($page, $this->company->apiKey);
                Log::channel('bling')->info("Company: ".$this->company->id." - ".$this->company->company_name.", page: ".$page);

                if (empty($data)) {
                    Log::channel('bling')->error("Company: ".$this->company->id." - ".$this->company->company_name.", Mensagem retornou vazia");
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
                    foreach ($data['pedidos'] as $reportRequest) {
                        $serviceBling->processDataRequest($reportRequest['pedido']);
                    }
                }

                $page++;

            } catch (Exception $exception) {
                $stop = true;
                Log::channel('bling')->error($exception);
            }
        }
    }

    public function failed($exception = null)
    {
        Log::channel('bling')->error($exception);
    }
}

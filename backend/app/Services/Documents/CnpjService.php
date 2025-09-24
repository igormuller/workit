<?php

namespace App\Services\Documents;

use App\Integrations\Speedio\SpeedioIntegration;
use App\Services\Documents\Scaffolds\CnpjServiceScaffold;
use App\Models\Cnpj;
use Carbon\Carbon;
use Exception;

class CnpjService
{
    /**
     * Function get consulting Cnpj
     * 
     * @param string $document
     * @return \App\Models\Cnpj
     */
    public static function consulting(string $document): Cnpj
    {
        $cnpj = Cnpj::where('cnpj', $document)->where('updated_at', '>=', Carbon::now()->addDays(-30))->get();

        if ($cnpj->isEmpty())
        {
            $cnpj = self::boot($document);
        } else {
            $cnpj = $cnpj->first();
        }

        return $cnpj;
    }

    /**
     * Function consulting api
     * 
     * @param string $cnpj
     * @return \App\Models\Cnpj
     */
    private static function boot(string $cnpj): Cnpj
    {
        $integrationResponse = SpeedioIntegration::consultingCnpj($cnpj);
        if(array_key_exists('error', $integrationResponse))
            throw new Exception($integrationResponse['error']);

        if (empty($integrationResponse)) 
            throw new Exception('Consulting Speedio Return Empty');

        $data = scaffoldPrepareData($integrationResponse, CnpjServiceScaffold::speedioToModelCnpj());

        if (isset($data['type_street'])) 
        {
            $data['street'] = $data['type_street'] . ' ' .$data['street'];
            unset($data['type_street']);
        }

        if (isset($data['open_date'])) 
        {
            $data['open_date'] = Carbon::createFromFormat('d/m/Y',$data['open_date'])->format('Y-m-d');
        }
        return Cnpj::updateOrCreate(
            [ 'cnpj' => $data['cnpj'] ],
            $data
        );
    }
}
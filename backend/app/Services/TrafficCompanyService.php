<?php

namespace App\Services;

use App\Models\TrafficCompany;

class TrafficCompanyService
{
    private $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function createTraffic(String $task)
    {
        TrafficCompany::create([
            'company_id' => $this->companyId,
            'task' => $task,
            'in_search' => false,
        ]);
    }

    public function removeTraffic(String $task)
    {
        TrafficCompany::where('company_id', $this->companyId)
            ->where('task', $task)
            ->delete();
    }
}

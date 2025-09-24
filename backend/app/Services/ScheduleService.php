<?php

namespace App\Services;

use RobersonFaria\DatabaseSchedule\Models\Schedule;

class ScheduleService
{
  
    public function createSchedule(String $cmd, int $companyId, string $expression = '*/3 * * * *')
    {
        $params = [
            'company_id' => [
                'value' => $companyId,
                'type' => "int",
            ]
        ];
        Schedule::create([
            'model' => 'company',
            'model_id' => $companyId,
            'command' => $cmd,
            'params' => $params,
            'expression' => $expression,
            'log_success' => 0,
            'log_error' => 0,
            'model' => 'company',
            'model_id' => $companyId
        ]);
        //atualmente todo cron é vinculado à company, ao alterar a regra é necessario ajustar parametros
    }
}

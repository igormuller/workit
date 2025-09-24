<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportInstallment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'report_request_id',
        'report_form_payment_id',
        'release_code',
        'value',
        'due_date',
        'observation',
        'destination',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_request()
    {
        return $this->belongsTo(ReportRequest::class);
    }

    public function report_form_payment()
    {
        return $this->belongsTo(ReportFormPayment::class);
    }
}

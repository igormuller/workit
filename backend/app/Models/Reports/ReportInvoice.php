<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportInvoice extends Model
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
        'serie',
        'number',
        'inssuance_date',
        'situation',
        'accessKey',
        'invoice_value',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_request()
    {
        return $this->belongsTo(ReportRequest::class);
    }
}

<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'report_customer_id',
        'store_order_number',
        'seller',
        'freight_value',
        'discount',
        'total_products',
        'total_sale',
        'number',
        'date',
        'expected_date',
        'situation',
        'store',
        'type_integration',
        'observations',
        'internal_observations',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_customer()
    {
        return $this->belongsTo(ReportCustomer::class);
    }

    public function report_installments()
    {
        return $this->hasMany(ReportInstallment::class);
    }

    public function report_invoices()
    {
        return $this->hasMany(ReportInvoice::class);
    }

    public function report_request_items()
    {
        return $this->hasMany(ReportRequestItem::class);
    }

    public function report_transports()
    {
        return $this->hasMany(ReportTransport::class);
    }
}

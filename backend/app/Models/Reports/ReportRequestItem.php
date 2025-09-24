<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportRequestItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'products_report_id',
        'report_request_id',
        'code',
        'description',
        'quantity',
        'value_unity',
        'price_cost',
        'discount_item',
        'unity',
        'gross_weight',
        'width',
        'height',
        'depth',
        'unit_measure',
        'detailed_description',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_request()
    {
        return $this->belongsTo(ReportRequest::class);
    }

    public function products_report()
    {
        return $this->belongsTo(ProductReport::class);
    }
}

<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportVolume extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'report_transport_id',
        'report_shipping_volume_id',
        'report_dimension_volume_id',
        'code',
        'service_code',
        'service',
        'tracking_code',
        'departure_code',
        'expected_delivery_time',
        'estimated_freight_value',
        'declared_value',
        'tracking_url',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_transport()
    {
        return $this->belongsTo(ReportTransport::class);
    }

    public function report_shipping_volume()
    {
        return $this->belongsTo(ReportShippingVolume::class);
    }

    public function report_dimension_volume()
    {
        return $this->belongsTo(ReportDimensionVolume::class);
    }
}

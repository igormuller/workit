<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTransport extends Model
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
        'report_transport_address_id',
        'shipping_company_name',
        'owner_code',
        'type_freight',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_request()
    {
        return $this->belongsTo(ReportRequest::class);
    }

    public function report_transport_address()
    {
        return $this->belongsTo(ReportTransportAddress::class);
    }

    public function report_volumes()
    {
        return $this->hasMany(ReportVolume::class);
    }
}

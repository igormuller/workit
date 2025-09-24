<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTransportAddress extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'name',
        'street',
        'number',
        'complement',
        'city',
        'district',
        'zip_code',
        'state'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_transport()
    {
        return $this->hasMany(ReportTransport::class);
    }
}

<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportCustomer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'code',
        'name',
        'owner_code',
        'state_code',
        'general_registration',
        'street',
        'number',
        'complement',
        'city',
        'district',
        'zip_code',
        'state',
        'email',
        'mobile',
        'phone',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_request()
    {
        return $this->hasMany(ReportRequest::class);
    }
}

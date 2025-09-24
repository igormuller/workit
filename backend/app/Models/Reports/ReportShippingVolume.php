<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportShippingVolume extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'number',
        'create_date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_volumes()
    {
        return $this->hasMany(ReportVolume::class);
    }
}

<?php

namespace App\Models\Reports;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportDimensionVolume extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'weight',
        'height',
        'width',
        'length',
        'diameter',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function report_volume()
    {
        return $this->hasMany(ReportVolume::class);
    }

    public function report_volumes()
    {
        return $this->hasMany(ReportVolume::class);
    }
}

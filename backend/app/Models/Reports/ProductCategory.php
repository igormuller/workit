<?php

namespace App\Models\Reports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'product_categories';
     
    protected $fillable = [
        'company_id',
        'code',
        'description',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

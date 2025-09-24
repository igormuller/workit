<?php

namespace App\Models\Reports;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReport extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'products_report';

    protected $fillable = [
        'company_id',
        'bling_id',
        'code',
        'description',
        'brand',
        'category_id',
    ];

    public function product_category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

}

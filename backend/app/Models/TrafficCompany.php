<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrafficCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'task',
        'in_search',
        'last_search_at'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

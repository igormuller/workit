<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cnpj extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cnpj',
        'company_name',
        'fantasy_name',
        'status',
        'email',
        'open_date',
        'zipcode',
        'state',
        'city',
        'district',
        'street',
        'number',
        'complement',
        'ddd',
        'phone',
    ];
}

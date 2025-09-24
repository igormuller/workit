<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_name',
        'fantasy_name',
        'owner_code',
        'state_code',
        'municipal_code',
        'email',
        'apiKey',
        'image',
        'active'
    ];

    public function company_addresses()
    {
        return $this->hasOne(CompanyAddress::class);
    }

    public function company_contacts()
    {
        return $this->hasOne(CompanyContact::class);
    }

    public function traffics_company()
    {
        return $this->hasMany(TrafficCompany::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_companies')->as('users');
    }
}

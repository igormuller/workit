<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyAddress;
use App\Models\CompanyContact;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Company::factory(3)
                // ->has(CompanyContact::factory(3), 'company_contacts')
                ->has(CompanyAddress::factory(3), 'company_addresses')
                ->create();
    }
}

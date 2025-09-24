<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $fakerBR = \Faker\Factory::create('pt_BR');
        return [
            'company_name' => $this->faker->company(),
            'fantasy_name' => $this->faker->companySuffix(),
            'owner_code' => $fakerBR->cnpj(),
            // 'state_code' => '',
            // 'municipal_code' => '',
            'email' => $this->faker->companyEmail(),
            'apiKey' => '',
            // 'image' => '',
        ];
    }
}

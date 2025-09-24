<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyAddressFactory extends Factory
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
            'nickname' => $this->faker->name(),
            'zip_code' => '',
            'state' => 'teste',
            'city' => $this->faker->city(),
            'district' => 'teste2',
            'street' => $this->faker->streetAddress(),
            'number' => $this->faker->numberBetween(15,2588),
            'complement' => 'teste3',
        ];
    }
}

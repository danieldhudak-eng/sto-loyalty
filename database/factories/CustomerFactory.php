<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'user_id'      => null,
            'sap_id'       => $this->faker->unique()->numerify('#####'),
            'company_name' => $this->faker->company(),
            'city'         => $this->faker->city(),
            'sales_org'    => '0216',
            'currency'     => 'EUR',
            'email'        => $this->faker->unique()->safeEmail(),
            'status'       => 'pending_invite',
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }
}

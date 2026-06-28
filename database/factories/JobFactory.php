<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    protected $model = Job::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = array_keys(Job::statuses());

        return [
            'user_id' => User::factory(),
            'title' => $this->faker->jobTitle(),
            'company' => $this->faker->company(),
            'status' => $this->faker->randomElement($statuses),
            'source' => $this->faker->randomElement(['LinkedIn', 'Indeed', 'Company site', 'Referral', null]),
            'link' => $this->faker->optional()->url(),
            'deadline' => $this->faker->optional()->date(),
            'applied_at' => $this->faker->optional()->date(),
            'notes' => $this->faker->optional()->paragraph(),
        ];
    }
}

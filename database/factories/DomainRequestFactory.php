<?php

namespace Database\Factories;

use App\Models\DomainRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DomainRequest>
 */
class DomainRequestFactory extends Factory
{
    protected $model = DomainRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'donor_name' => fake()->name(),
            'requested_host' => 'links.'.fake()->domainName(),
            'purpose' => fake()->sentence(),
            'institution' => null,
            'target_type' => DomainRequest::TARGET_REDIRECT,
            'status' => DomainRequest::STATUS_PENDING,
            'tos_agreed' => true,
            'privacy_agreed' => true,
            'donation_confirmed' => true,
            'accept_notifications' => false,
            'domain_id' => null,
            'reviewed_at' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => DomainRequest::STATUS_PENDING]);
    }

    public function accepted(): static
    {
        return $this->state(['status' => DomainRequest::STATUS_ACCEPTED]);
    }

    public function declined(): static
    {
        return $this->state(['status' => DomainRequest::STATUS_DECLINED]);
    }

    public function verified(): static
    {
        return $this->state(['status' => DomainRequest::STATUS_VERIFIED]);
    }
}

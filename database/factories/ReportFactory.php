<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'reporter_email' => fake()->safeEmail(),
            'reported_url' => 'bezn.me/'.fake()->unique()->regexify('[a-z0-9]{6}'),
            'category' => fake()->randomElement(['spam', 'phishing', 'malware', 'abuse', 'copyright', 'other']),
            'message' => fake()->sentence(12),
            'status' => 'open',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visitor_hash' => hash('sha256', (string) Str::uuid()),
            'ip_hash' => hash('sha256', Str::random(16)),
            'visited_on' => now()->toDateString(),
            'path' => '/',
            'referrer' => null,
            'referrer_host' => null,
            'utm_source' => null,
            'utm_medium' => null,
            'utm_campaign' => null,
            'source' => Visit::SourceDirect,
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        ];
    }

    public function fromSource(string $source): static
    {
        return $this->state(fn (): array => ['source' => $source]);
    }
}

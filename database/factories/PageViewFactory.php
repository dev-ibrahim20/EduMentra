<?php

namespace Database\Factories;

use App\Models\PageView;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageView>
 */
class PageViewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory(),
            'type' => PageView::TypeView,
            'path' => '/',
            'route_name' => 'home',
        ];
    }

    public function forPage(string $path, ?string $routeName = null): static
    {
        return $this->state(fn (): array => ['path' => $path, 'route_name' => $routeName]);
    }

    public function submission(string $path, string $routeName): static
    {
        return $this->state(fn (): array => ['type' => PageView::TypeSubmission, 'path' => $path, 'route_name' => $routeName]);
    }
}

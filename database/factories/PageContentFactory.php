<?php

namespace Database\Factories;

use App\Enums\PageContentSlot;
use App\Models\PageContent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageContent>
 */
class PageContentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slot' => $this->faker->unique()->randomElement(PageContentSlot::cases()),
            'content' => $this->faker->paragraphs(2, true),
        ];
    }
}

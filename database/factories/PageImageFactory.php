<?php

namespace Database\Factories;

use App\Enums\PageSlot;
use App\Models\PageImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageImage>
 */
class PageImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slot' => $this->faker->unique()->randomElement(PageSlot::imageCases()),
            'image_path' => 'photos/'.$this->faker->slug().'.jpg',
            'alt_text' => $this->faker->sentence(4),
        ];
    }
}

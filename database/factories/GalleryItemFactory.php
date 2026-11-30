<?php

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image_path' => 'gallery/'.fake()->unique()->slug().'.jpg',
            'title' => fake()->sentence(3),
            'caption' => '<p>'.fake()->sentence().'</p>',
            'sort_order' => 0,
        ];
    }
}

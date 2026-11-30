<?php

namespace Database\Factories;

use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => Document::CATEGORY_CERTIFICATE,
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'file_path' => 'documents/'.fake()->unique()->slug().'.pdf',
            'issued_at' => fake()->dateTimeBetween('-3 years'),
            'sort_order' => 0,
        ];
    }

    public function cv(): static
    {
        return $this->state([
            'category' => Document::CATEGORY_CV,
            'title' => 'Curriculum Vitae',
        ]);
    }

    public function coverLetter(): static
    {
        return $this->state([
            'category' => Document::CATEGORY_COVER_LETTER,
            'title' => 'Cover letter',
        ]);
    }
}

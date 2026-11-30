<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\VisitorLog;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VisitorLog>
 */
class VisitorLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => VisitorLog::TYPE_PAGE_VIEW,
            'document_id' => null,
            'visitor_hash' => hash('sha256', fake()->unique()->uuid()),
            'referrer' => fake()->boolean(30) ? fake()->url() : null,
            'user_agent' => fake()->userAgent(),
        ];
    }

    public function documentPageView(): static
    {
        return $this->state(['type' => VisitorLog::TYPE_DOCUMENT_PAGE_VIEW]);
    }

    public function documentOpen(Document $document): static
    {
        return $this->state([
            'type' => VisitorLog::TYPE_DOCUMENT_OPEN,
            'document_id' => $document->getKey(),
        ]);
    }

    /**
     * Pin the log to a moment in time, for building up dashboard fixtures.
     */
    public function recordedAt(CarbonInterface $moment): static
    {
        return $this->state([
            'created_at' => $moment,
            'updated_at' => $moment,
        ]);
    }

    /**
     * Reuse one visitor identity across several logs.
     */
    public function fromVisitor(string $visitorHash): static
    {
        return $this->state(['visitor_hash' => $visitorHash]);
    }
}

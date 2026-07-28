<?php

namespace App\Services;

use App\Models\Signalement;
use Illuminate\Support\Arr;
use Laravel\Ai\Ai;

class SignalementSimilarityService
{
    public function analyze(Signalement $signalement): array
    {
        $candidates = Signalement::query()
            ->where('id', '!=', $signalement->id)
            ->where('status', '!=', 'resolved')
            ->where('category', $signalement->category)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        if ($candidates->isEmpty()) {
            return ['similar' => false, 'score' => 0, 'reason' => 'No comparable signalements found.'];
        }

        $prompt = <<<PROMPT
You are comparing municipal reports. Return ONLY valid JSON with this exact structure:
{
  "similar": true,
  "score": 92,
  "reason": ""
}

Compare this report to the following candidates and decide whether they are likely duplicates:
{$signalement->description}

Candidates:
{$candidates->take(5)->map(fn (Signalement $item) => "- {$item->description} | lat: {$item->latitude}, lng: {$item->longitude}")->implode("\n")}
PROMPT;

        try {
            $response = Ai::text()->generate($prompt, options: [
                'temperature' => 0.1,
                'max_tokens' => 120,
            ]);

            $content = trim($response->text ?? '');
            $decoded = json_decode($content, true);

            if (! is_array($decoded)) {
                return ['similar' => false, 'score' => 0, 'reason' => 'AI response was invalid.'];
            }

            return [
                'similar' => (bool) Arr::get($decoded, 'similar', false),
                'score' => max(0, min(100, (int) Arr::get($decoded, 'score', 0))),
                'reason' => (string) Arr::get($decoded, 'reason', 'No reason provided.'),
            ];
        } catch (\Throwable $exception) {
            return ['similar' => false, 'score' => 0, 'reason' => 'AI similarity analysis failed.'];
        }
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Laravel\Ai\Ai;

class SignalementAnalyzer
{
    public function analyze(array $data): array
    {
        $description = (string) Arr::get($data, 'description', '');

        if (blank($description)) {
            return $this->fallback($description);
        }

        $prompt = <<<PROMPT
You are a municipal reporting assistant. Return ONLY valid JSON with this exact structure:
{
  "category": "",
  "priority": "",
  "urgency": 1,
  "summary": "",
  "department": ""
}

Classify this report:
{$description}
PROMPT;

        try {
            $response = Ai::text()->generate($prompt, options: [
                'temperature' => 0.2,
                'max_tokens' => 180,
            ]);

            $content = trim($response->text ?? '');

            if (empty($content)) {
                return $this->fallback($description);
            }

            $decoded = json_decode($content, true);
            if (! is_array($decoded)) {
                return $this->fallback($description);
            }

            return [
                'category' => (string) ($decoded['category'] ?? 'Unknown'),
                'priority' => in_array((string) ($decoded['priority'] ?? ''), ['low', 'medium', 'high'], true)
                    ? (string) ($decoded['priority'] ?? 'medium')
                    : 'medium',
                'urgency' => max(1, min(5, (int) ($decoded['urgency'] ?? 3))),
                'summary' => (string) ($decoded['summary'] ?? Str::limit($description, 140)),
                'department' => (string) ($decoded['department'] ?? ''),
            ];
        } catch (\Throwable $exception) {
            return $this->fallback($description);
        }
    }

    protected function fallback(string $description): array
    {
        return [
            'category' => 'Unknown',
            'priority' => 'medium',
            'urgency' => 3,
            'summary' => Str::limit($description, 140) ?: 'Nouvelle signalisation',
            'department' => null,
        ];
    }
}

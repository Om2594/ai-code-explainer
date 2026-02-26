<?php

namespace App\Services;

use JordanDalton\Anthropic\Anthropic;

class CodeExplainerService
{
    private Anthropic $client;

    public function __construct()
    {
        $this->client = new Anthropic(
            apiKey: config('services.anthropic.key')
        );
    }

    /**
     * Generate an explanation for the provided code
     */
    public function explain(string $code, string $language): string
    {
        $prompt = $this->buildExplanationPrompt($code, $language);

        $response = $this->client->messages()->create(
            model: 'claude-3-5-sonnet-20241022',
            maxTokens: 1024,
            messages: [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
        );

        return $response->content[0]->text;
    }

    /**
     * Generate an optimized version of the code
     */
    public function optimize(string $code, string $language): string
    {
        $prompt = $this->buildOptimizationPrompt($code, $language);

        $response = $this->client->messages()->create(
            model: 'claude-3-5-sonnet-20241022',
            maxTokens: 2048,
            messages: [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
        );

        return $response->content[0]->text;
    }

    /**
     * Analyze time and space complexity
     */
    public function analyzeComplexity(string $code, string $language): array
    {
        $prompt = $this->buildComplexityPrompt($code, $language);

        $response = $this->client->messages()->create(
            model: 'claude-3-5-sonnet-20241022',
            maxTokens: 512,
            messages: [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
        );

        return $this->parseComplexityResponse($response->content[0]->text);
    }

    private function buildExplanationPrompt(string $code, string $language): string
    {
        return <<<PROMPT
Please provide a concise 2-4 sentence explanation of what this {$language} code does.
Focus on the main purpose and key operations.

Code:
```{$language}
{$code}
```

Explanation:
PROMPT;
    }

    private function buildOptimizationPrompt(string $code, string $language): string
    {
        return <<<PROMPT
Please provide an optimized version of this {$language} code.
Improve performance, readability, and follow best practices.
Return only the optimized code without explanations.

Original Code:
```{$language}
{$code}
```

Optimized Code:
```{$language}
PROMPT;
    }

    private function buildComplexityPrompt(string $code, string $language): string
    {
        return <<<PROMPT
Analyze the time and space complexity of this {$language} code.
Provide your answer in this format:
Time Complexity: O(...)
Space Complexity: O(...)
Brief explanation of why.

Code:
```{$language}
{$code}
```
PROMPT;
    }

    private function parseComplexityResponse(string $response): array
    {
        $complexity = [
            'time' => 'Unknown',
            'space' => 'Unknown',
            'explanation' => $response,
        ];

        if (preg_match('/Time\s*Complexity:\s*([^\n]+)/i', $response, $matches)) {
            $complexity['time'] = trim($matches[1]);
        }

        if (preg_match('/Space\s*Complexity:\s*([^\n]+)/i', $response, $matches)) {
            $complexity['space'] = trim($matches[1]);
        }

        return $complexity;
    }
}

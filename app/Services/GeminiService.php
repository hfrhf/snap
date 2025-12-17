<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Generate product description from image
     */
    public function generateDescription(string $base64Image, string $language, string $tone): array
    {
        try {
            $prompt = $this->buildPrompt($language, $tone);

            $response = Http::timeout(60)
                ->post($this->apiUrl . '?key=' . $this->apiKey, [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $prompt
                                ],
                                [
                                    'inline_data' => [
                                        'mime_type' => 'image/jpeg',
                                        'data' => $base64Image
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'topK' => 40,
                        'topP' => 0.95,
                        'maxOutputTokens' => 1024,
                    ]
                ]);

            if ($response->failed()) {
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return [
                    'success' => false,
                    'error' => 'API request failed: ' . $response->body()
                ];
            }

            $data = $response->json();

            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                return [
                    'success' => false,
                    'error' => 'Invalid API response format'
                ];
            }

            $generatedText = $data['candidates'][0]['content']['parts'][0]['text'];

            return [
                'success' => true,
                'content' => $generatedText
            ];

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Build the system prompt based on language and tone
     */
    private function buildPrompt(string $language, string $tone): string
    {
        $toneDescriptions = [
            'professional' => 'professional and trustworthy',
            'enthusiastic' => 'enthusiastic, exciting, and hype-driven',
            'minimalist' => 'minimalist, clean, and concise',
            'humorous' => 'humorous, witty, and engaging'
        ];

        $toneDescription = $toneDescriptions[$tone] ?? 'professional';

        return "Act as an expert e-commerce copywriter with years of experience in creating high-converting product descriptions.

Analyze the visual details of this product image carefully:
- Identify the product type, colors, materials, and unique features
- Notice any branding, packaging, or special characteristics
- Consider the target audience based on the product's appearance

Write a persuasive product description in {$language} with a {$toneDescription} tone.

Format your output as clean HTML using:
- <h3> for the product title (catchy and attention-grabbing)
- <p> for the main description (2-3 paragraphs highlighting benefits and features)
- <ul> with <li> for key features/bullet points (4-6 items)

Make it compelling, benefit-focused, and ready to convert browsers into buyers. Do not include any markdown code blocks or extra formatting - just return pure HTML.";
    }
}

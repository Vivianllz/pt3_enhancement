<?php
// ===== Google Gemini API =====
define('GEMINI_API_KEY', 'AQ.Ab8RN6IFCTcJbV2c5LSDjFFj2GxE3hNPi_UnOfYAfpIw8VWMfA');
define('GEMINI_ENDPOINT', 'https://generativelanguage.googleapis.com/v1beta/models/');

// Models are tried in order: fast one first, stronger model as fallback
define('GEMINI_MODELS', ['gemini-3.1-flash-lite', 'gemini-3.6-flash']);

function geminiRequest($model, $prompt) {
    $url = GEMINI_ENDPOINT . $model . ':generateContent';

    $generationConfig = [
        'temperature' => 0.4,
        'maxOutputTokens' => 900
    ];
    // lite models do not accept thinking settings
    if (strpos($model, 'lite') === false) {
        $generationConfig['thinkingConfig'] = ['thinkingBudget' => 0];
    }

    $payload = [
        'contents' => [[
            'role' => 'user',
            'parts' => [['text' => $prompt]]
        ]],
        'generationConfig' => $generationConfig
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'x-goog-api-key: ' . GEMINI_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 45);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);

    if ($response === false) {
        return ['ok' => false, 'retry' => true, 'error' => $curlError ?: 'network error'];
    }

    $data = json_decode($response, true);

    if ($httpCode === 200 && !empty($data['candidates'][0]['content']['parts'])) {
        $text = '';
        foreach ($data['candidates'][0]['content']['parts'] as $part) {
            $text .= $part['text'] ?? '';
        }
        $text = trim($text);
        if ($text !== '') {
            return ['ok' => true, 'text' => $text];
        }
    }

    $message = $data['error']['message'] ?? ('HTTP ' . $httpCode);
    $retry = ($httpCode === 429 || $httpCode >= 500);
    return ['ok' => false, 'retry' => $retry, 'error' => $message];
}

function geminiGenerate($prompt) {
    $lastError = '';

    foreach (GEMINI_MODELS as $model) {
        for ($attempt = 1; $attempt <= 2; $attempt++) {
            $result = geminiRequest($model, $prompt);

            if ($result['ok']) {
                return $result['text'];
            }

            $lastError = $model . ': ' . $result['error'];

            if (!$result['retry']) {
                break;
            }

            usleep(800000);
        }
    }

    return 'AI analysis is temporarily unavailable (' . $lastError . ').';
}

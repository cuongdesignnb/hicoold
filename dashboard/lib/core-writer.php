<?php
function runWriter($prompt) {
    $secureKey = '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'; // Thay bằng OpenAI key thật
    $url = 'https://api.openai.com/v1/chat/completions';

    $data = [
        "model" => "gpt-4.1",
        "messages" => [
            ["role" => "system", "content" => "Bạn là một chuyên gia viết bài SEO chuẩn, viết bằng tiếng Việt, dễ hiểu."],
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 0.7
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $secureKey,
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($data),
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    return $result['choices'][0]['message']['content'] ?? null;
}

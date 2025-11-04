<?php
require_once __DIR__ . '/openai_config.php';

/**
 * Gửi triệu chứng lên OpenAI GPT để phân tích chẩn đoán
 */
function analyze_symptoms($input) {
    global $api_key; // lấy key từ openai_config.php

    $prompt = "Bạn là bác sĩ AI. Hãy phân tích triệu chứng bệnh của bệnh nhân và trả lời bằng tiếng Việt, ngắn gọn, rõ ràng.
    Triệu chứng: \"$input\"
    Trả lời dạng:
    Bệnh có thể mắc: ...
    Gợi ý điều trị: ...";

    $data = [
        "model" => "gpt-4o-mini",  // có thể đổi thành "gpt-4o"
        "messages" => [
            ["role" => "system", "content" => "Bạn là bác sĩ AI nhiều kinh nghiệm."],
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 0.7
    ];

    $response = call_openai_api($data, $api_key);

    if ($response && isset($response['choices'][0]['message']['content'])) {
        $content = $response['choices'][0]['message']['content'];

        // Phân tách bệnh và gợi ý điều trị nếu có
        $benh = "Không rõ";
        $goiy = $content;

        if (preg_match('/Bệnh.*?:\s*(.*)/i', $content, $m)) {
            $benh = trim($m[1]);
        }
        if (preg_match('/Gợi.*?:\s*(.*)/i', $content, $n)) {
            $goiy = trim($n[1]);
        }

        return [
            'benh' => $benh,
            'goi_y' => $goiy
        ];
    }

    return [
        'benh' => 'Không rõ',
        'goi_y' => '⚠️ Hệ thống AI tạm thời không phản hồi.'
    ];
}

/**
 * Hàm gọi API OpenAI (sử dụng key an toàn từ .env)
 */
function call_openai_api($data, $api_key) {
    $url = "https://api.openai.com/v1/chat/completions";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        error_log('OpenAI API Error: ' . curl_error($ch));
        curl_close($ch);
        return null;
    }

    curl_close($ch);
    return json_decode($response, true);
}
?>

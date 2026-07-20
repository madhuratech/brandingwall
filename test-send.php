<?php
$phone = '9629632011';
$templateName = 'invalid_template_name_test_123';
$parameters = [["type" => "text", "text" => "Test"]];

$postData = [
    "messaging_product" => "whatsapp",
    "recipient_type" => "individual",
    "to" => $phone,
    "type" => "template",
    "template" => [
        "name" => $templateName,
        "language" => [
            "code" => "en"
        ],
        "components" => [
            [
                "type" => "body",
                "parameters" => $parameters
            ]
        ]
    ]
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($postData),
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer PXJAiU56dE615fHYpBoJSQ',
        'Content-Type: application/json'
    ],
]);

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

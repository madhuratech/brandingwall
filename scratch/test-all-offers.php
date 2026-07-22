<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function testTemplate($name, $params) {
    $curl = curl_init();
    $postData = [
        "messaging_product" => "whatsapp",
        "recipient_type" => "individual",
        "to" => "918270589086",
        "type" => "template",
        "template" => [
            "name" => $name,
            "language" => ["code" => "en"],
            "components" => [
                [
                    "type" => "body",
                    "parameters" => array_map(function($p) { return ["type" => "text", "text" => (string)$p]; }, $params)
                ]
            ]
        ]
    ];

    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
        CURLOPT_RETURNTRANSFER => true,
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
    echo "Sent {$name} - HTTP {$httpCode}\n";
}

// Test sending all 3 templates with simple parameters
testTemplate('ksl_booking_offer1', ['Test Offer 1', 'OFFER-001', '100', '80']);
sleep(2);
testTemplate('ksl_booking_offer2', ['Test Offer 2', 'OFFER-002', '1', '100', 'Combo Test']);
sleep(2);
testTemplate('ksl_booking_offer_3', ['Test Offer 3', 'OFFER-003', '1', 'Special Test']);

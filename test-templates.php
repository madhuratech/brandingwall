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

    echo "Template: {$name}\n";
    echo "HTTP Code: {$httpCode}\n";
    echo "Response: {$response}\n";
    echo "---------------------------------\n";
}

// Let's test different candidate templates
testTemplate('ksl_flashsale_booked', ['Param1', 'Param2', 'Param3']);
testTemplate('ksl_flashsale_booked_new', ['Param1', 'Param2', 'Param3']);
testTemplate('ksl_flashsale_booked_v2', ['Param1', 'Param2', 'Param3', 'Param4', 'Param5']);
testTemplate('ksl_flashsale_booking_product1', ['Param1', 'Param2', 'Param3', 'Param4']);
testTemplate('ksl_flashsale_booking_product2', ['Param1', 'Param2', 'Param3', 'Param4', 'Param5']);
testTemplate('ksl_flashsale_booking_product3', ['Param1', 'Param2', 'Param3', 'Param4']);

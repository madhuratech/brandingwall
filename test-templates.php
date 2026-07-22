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

testTemplate('ksl_booking_offer1', ['Param1', 'Param2', '100', '80']);
testTemplate('ksl_booking_offer2', ['Param1', 'Param2', '1', '100', 'Combo Info']);
testTemplate('ksl_booking_offer_3', ['Param1', 'Param2', '1', 'Offer Info']);
testTemplate('ksl_flashsale_booking_brandowner', ['http://bit.ly/3KRkGdu', 'Test Customer', 'Get BBQ Pizza @ 40% OFF*', 'OFFER-5LO00PQC']);
testTemplate('ksl_flashsale_booking_v3', ['nebulacaff', 'Nebula Caff Address', 'Get BBQ Pizza @ 40% OFF*', 'http://bit.ly/3KRkGdu']);
testTemplate('ksl_flashsale_booking_common', ['nebulacaff', 'Nebula Caff Address', 'http://bit.ly/3KRkGdu', '6369980868']);

<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\FlashSaleBooking;
use App\Models\FlashSale;
use App\Models\Company;

class SendBookingNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $bookingId)
    {
        $this->bookingId = $bookingId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $startTime = microtime(true);
        Log::info('Start sending WhatsApp notifications for booking: ' . $this->bookingId);

        // 1. Database Verification
        $booking = FlashSaleBooking::find($this->bookingId);
        if (!$booking) {
            Log::error('WhatsApp Delivery Error: Booking details not found for ID ' . $this->bookingId);
            return;
        }

        $flashsale = FlashSale::with('levels')->find($booking->flash_sale_id);
        if (!$flashsale) {
            Log::error('WhatsApp Delivery Error: Flash sale/Offer details not found', [
                'booking_id' => $this->bookingId,
                'flash_sale_id' => $booking->flash_sale_id
            ]);
            return;
        }

        $bookedLevel = $flashsale->levels->firstWhere('id', $booking->flash_sale_level_id);
        if (!$bookedLevel) {
            Log::error('WhatsApp Delivery Error: Product level details not found', [
                'booking_id' => $this->bookingId,
                'level_id' => $booking->flash_sale_level_id
            ]);
            return;
        }

        $company = Company::with('user')->find($flashsale->user_id);
        if (!$company) {
            Log::error('WhatsApp Delivery Error: Shop/Company details not found', [
                'booking_id' => $this->bookingId,
                'brand_user_id' => $flashsale->user_id
            ]);
            return;
        }

        $customerPhoneRaw = $booking->phone;
        $brandOwnerPhoneRaw = $company->user->phone_number ?? $company->phone_number;
        $adminPhoneRaw = env('ADMIN_PHONE_NUMBER', '9629632011');

        $customerId = $booking->user_id ?? 'N/A';
        $brandOwnerId = $flashsale->user_id;
        $adminId = 'Admin';

        // 2. Format and Validate Phone Numbers
        $customerPhone = $this->formatAndValidatePhone($customerPhoneRaw, 'Customer', $booking->id);
        $ownerPhone = $this->formatAndValidatePhone($brandOwnerPhoneRaw, 'Brand Owner', $booking->id);
        $adminPhone = $this->formatAndValidatePhone($adminPhoneRaw, 'Admin', $booking->id);

        Log::info('Booking Completed. Dispatching sequential notifications with delays.');

        $seqTiming = [];
        $seqTiming['start'] = microtime(true);

        // --- 1. Customer: OTP Template ---
        $otpSent = false;
        if ($customerPhone) {
            $seqTiming['otp_before'] = microtime(true);
            Log::info('→ Sending OTP Template...');
            try {
                $response = $this->sendMsgOTP($flashsale->otp, $customerPhone, $booking->id, $customerId, $brandOwnerId, $adminId, 'Customer');
                if ($response && isset($response['success']) && $response['success']) {
                    $otpSent = true;
                    Log::info('OTP Sent Successfully');
                } else {
                    $reason = $response['reason'] ?? 'Unknown error';
                    Log::error('→ OTP Response: Failed - ' . $reason);
                }
                } catch (\Exception $e) {
                Log::error('→ OTP Response: Failed - ' . $e->getMessage());
            }
            $seqTiming['otp_after'] = microtime(true);
            Log::info('SEQUENCE_TIMING: OTP template completed', [
                'booking_id' => $booking->id,
                'duration_ms' => round(($seqTiming['otp_after'] - $seqTiming['otp_before']) * 1000, 1),
                'elapsed_from_start_ms' => round(($seqTiming['otp_after'] - $seqTiming['start']) * 1000, 1)
            ]);
        } else {
            Log::error('WhatsApp Skip: Customer phone number is invalid or missing', ['booking_id' => $booking->id]);
        }

        // Wait 5 seconds to guarantee that OTP is processed and delivered on phone before next templates
        sleep(5);

        // --- 2. Customer: Product Template ---
        $productSent = false;
        if ($customerPhone) {
            $discountType = strtolower($bookedLevel->discount_type ?? '');
            $isCombo = ($discountType === 'combo');
            Log::info("PRODUCT_TEMPLATE_CHECK: discount_type_raw='{$bookedLevel->discount_type}' normalized='{$discountType}' isCombo=" . ($isCombo ? 'true' : 'false') . " booking_id={$booking->id}");
            $templateLogName = $isCombo ? 'Combo Product Template' : 'Product Template';
            $templateName = $isCombo ? 'ksl_booking_offer2' : ($discountType === 'percentage' || $discountType === 'fixed' ? 'ksl_booking_offer1' : ($discountType === 'no_price' ? 'ksl_booking_offer_3' : 'ksl_booking_offer1'));
            Log::info("→ Sending {$templateLogName} (template: {$templateName})...");
            try {
                if ($discountType === 'percentage' || $discountType === 'fixed') {
                    $productTemplate = 'ksl_booking_offer1';
                    $productParams = [
                        (string)($flashsale->title ?? ''),
                        (string)($flashsale->offer_id ?? ''),
                        (string)($bookedLevel->actual_price ?? 0),
                        (string)($bookedLevel->offer_price ?? 0)
                    ];
                } elseif ($discountType === 'combo') {
                    $productTemplate = 'ksl_booking_offer2';
                    $productParams = [
                        (string)($flashsale->title ?? ''),
                        (string)($flashsale->offer_id ?? ''),
                        (string)($bookedLevel->level_order ?? ''),
                        (string)($bookedLevel->actual_price ?? 0),
                        (string)($bookedLevel->offer_text ?? '')
                    ];
                } elseif ($discountType === 'no_price') {
                    $productTemplate = 'ksl_booking_offer_3';
                    $offerText = !empty($bookedLevel->offer_text) ? $bookedLevel->offer_text : 'Special Offer';
                    $productParams = [
                        (string)($flashsale->title ?? ''),
                        (string)($flashsale->offer_id ?? ''),
                        (string)($bookedLevel->level_order ?? ''),
                        (string)$offerText
                    ];
                } else {
                    $productTemplate = 'ksl_booking_offer1';
                    $productParams = [
                        (string)($flashsale->title ?? ''),
                        (string)($flashsale->offer_id ?? ''),
                        (string)($bookedLevel->actual_price ?? 0),
                        (string)($bookedLevel->offer_price ?? 0)
                    ];
                }

                // Check whether any variable is null, empty, or missing before sending
                foreach ($productParams as $index => $param) {
                    if ($param === null || $param === '') {
                        Log::warning("PRODUCT_TEMPLATE: Parameter at index {$index} is empty or null for booking ID {$booking->id}", [
                            'template' => $productTemplate,
                            'params' => $productParams
                        ]);
                        if ($param === null) {
                            $productParams[$index] = '';
                        }
                    }
                }

                $seqTiming['product_before'] = microtime(true);
                $productSent = $this->sendMsg($productParams, $customerPhone, $productTemplate, $booking->id, $customerId, $brandOwnerId, $adminId, 'Customer', 'Customer Product Response');
                $seqTiming['product_after'] = microtime(true);
                Log::info('SEQUENCE_TIMING: Product template completed', [
                    'booking_id' => $booking->id,
                    'template' => $productTemplate,
                    'isCombo' => $isCombo,
                    'duration_ms' => round(($seqTiming['product_after'] - $seqTiming['product_before']) * 1000, 1),
                    'elapsed_from_start_ms' => round(($seqTiming['product_after'] - $seqTiming['start']) * 1000, 1)
                ]);

                if ($productSent) {
                    Log::info("{$templateLogName} Sent Successfully");
                } else {
                    Log::error('→ Product Response: Failed');
                    if ($isCombo) {
                        Log::warning("Combo Product Template failed, retrying after 3s delay...");
                        sleep(3);
                        $seqTiming['product_retry_before'] = microtime(true);
                        $productSent = $this->sendMsg($productParams, $customerPhone, $productTemplate, $booking->id, $customerId, $brandOwnerId, $adminId, 'Customer', 'Customer Product Response (Retry)');
                        $seqTiming['product_retry_after'] = microtime(true);
                        Log::info('SEQUENCE_TIMING: Product template retry completed', [
                            'booking_id' => $booking->id,
                            'template' => $productTemplate,
                            'duration_ms' => round(($seqTiming['product_retry_after'] - $seqTiming['product_retry_before']) * 1000, 1),
                            'elapsed_from_start_ms' => round(($seqTiming['product_retry_after'] - $seqTiming['start']) * 1000, 1)
                        ]);
                        if ($productSent) {
                            Log::info("{$templateLogName} Sent Successfully on retry");
                        } else {
                            Log::error("→ {$templateLogName} also failed on retry");
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('→ Product Response: Failed - ' . $e->getMessage());
                $productSent = false;
            }
        } else {
            Log::error('PRODUCT_TEMPLATE Skip: Customer phone number is invalid or missing', ['booking_id' => $booking->id]);
        }

        // Wait before sending Shop Details to respect Meta/WhatsApp delivery order
        if ($customerPhone) {
            if ($isCombo) {
                // Combo Offer (ksl_booking_offer2) may experience delivery delay by Meta, so we wait longer
                sleep(20);
            } else {
                sleep(10);
            }
        }

        // --- 3. Customer: Common Shop Template (only if Product Template was sent successfully) ---
        $shopSent = false;
        if ($customerPhone) {
            if (!$productSent) {
                Log::warning('SEQUENCE_GUARD: Skipping Shop Details Template because Product Template was not sent successfully', [
                    'booking_id' => $booking->id,
                    'isCombo' => $isCombo ?? false
                ]);
            } else {
                $seqTiming['shop_before'] = microtime(true);
                Log::info('→ Sending Shop Details Template...');
                try {
                    $mapUrl = $flashsale->location_map;
                    if (!empty($mapUrl)) {
                        if (str_starts_with(strtolower(trim($mapUrl)), 'http')) {
                            $mapUrl = trim($mapUrl);
                        } elseif (preg_match('/^-?[0-9.]+,-?[0-9.]+$/', trim($mapUrl))) {
                            $mapUrl = 'https://maps.google.com/?q=' . trim($mapUrl);
                        } else {
                            $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(trim($mapUrl));
                        }
                    } else {
                        $searchQuery = ($company->company_name ?? '') . ' ' . ($company->address_line_1 ?? '') . ' ' . ($company->pincode ?? '');
                        $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(trim($searchQuery));
                    }

                    $commonParams = [
                        $company->company_name ?? '',
                        $flashsale->pickup_location ?? '',
                        $mapUrl,
                        $flashsale->phone_number ?? ''
                    ];

                    $shopSent = $this->sendMsg($commonParams, $customerPhone, 'ksl_flashsale_booking_common', $booking->id, $customerId, $brandOwnerId, $adminId, 'Customer', 'Customer Common Response');
                    $seqTiming['shop_after'] = microtime(true);
                    Log::info('SEQUENCE_TIMING: Shop Details template completed', [
                        'booking_id' => $booking->id,
                        'duration_ms' => round(($seqTiming['shop_after'] - $seqTiming['shop_before']) * 1000, 1),
                        'elapsed_from_start_ms' => round(($seqTiming['shop_after'] - $seqTiming['start']) * 1000, 1)
                    ]);
                    if ($shopSent) {
                        Log::info('Shop Details Template Sent Successfully');
                    } else {
                        Log::error('→ Shop Details Response: Failed');
                    }
                } catch (\Exception $e) {
                    Log::error('→ Shop Details Response: Failed - ' . $e->getMessage());
                }
            }
        }

        Log::info('Customer Flow Completed');

        // Wait 2 seconds before sending the Brand Owner Template
        sleep(2);

        // --- 4. Brand Owner: Notification Template ---
        Log::info('STEP 4 - Sending Brand Owner Template');
        if ($ownerPhone) {
            try {
                $brandOwnerParams = [
                    $flashsale->location_map ?? '',
                    $booking->customer_name ?? '',
                    $flashsale->title ?? '',
                    $flashsale->offer_id ?? ''
                ];

                Log::info('Booking WhatsApp: Sending Brand Owner Template to Brand Owner', [
                    'template' => 'ksl_flashsale_booking_brandowner', 'phone' => $ownerPhone, 'params' => $brandOwnerParams
                ]);

                $this->sendMsg($brandOwnerParams, $ownerPhone, 'ksl_flashsale_booking_brandowner', $booking->id, $customerId, $brandOwnerId, $adminId, 'Brand Owner');
            } catch (\Exception $e) {
                Log::error('Exception sending Brand Owner Notification: ' . $e->getMessage(), ['phone' => $ownerPhone]);
            }
        } else {
            Log::error('WhatsApp Skip: Brand Owner phone number is invalid or missing', ['booking_id' => $booking->id]);
        }

        // Wait 2 seconds before sending the Admin Template
        sleep(2);

        // --- 5. Admin: Notification Template ---
        Log::info('STEP 5 - Sending Admin Template');
        if ($adminPhone) {
            try {
                $adminParams = [
                    $company->company_name ?? '',
                    $flashsale->pickup_location ?? '',
                    $flashsale->title ?? '',
                    $flashsale->location_map ?? ''
                ];

                $adminTemplate = env('WHATSAPP_TEMPLATE_ADMIN', 'ksl_flashsale_booking_v3');
                Log::info('Booking WhatsApp: Sending Admin Template to Admin', [
                    'template' => $adminTemplate, 'phone' => $adminPhone, 'params' => $adminParams
                ]);

                $this->sendMsg($adminParams, $adminPhone, $adminTemplate, $booking->id, $customerId, $brandOwnerId, $adminId, 'Admin');
            } catch (\Exception $e) {
                Log::error('Exception sending Admin Notification: ' . $e->getMessage(), ['phone' => $adminPhone]);
            }
        } else {
            Log::error('WhatsApp Skip: Admin phone number is invalid or missing', ['booking_id' => $booking->id]);
        }

        $totalDuration = microtime(true) - $startTime;
        Log::info('Completed WhatsApp notifications process for booking ' . $this->bookingId . ' in ' . round($totalDuration, 2) . ' seconds.');
    }

    /**
     * Clean and validate phone number.
     */
    private function formatAndValidatePhone($phone, $role, $bookingId)
    {
        if (empty($phone)) {
            Log::warning("Phone Validation Warning: $role phone number is empty.", ['booking_id' => $bookingId]);
            return null;
        }

        // Strip spaces and special characters
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        // Prepend country code 91 if it's a 10-digit number
        if (strlen($cleaned) === 10) {
            $cleaned = '91' . $cleaned;
        }

        // Validate formatting and length
        if (strlen($cleaned) < 10 || strlen($cleaned) > 15) {
            Log::error("Phone Validation Error: $role phone number '$phone' resolved to invalid length '$cleaned'. Skipping.", ['booking_id' => $bookingId]);
            return null;
        }

        return $cleaned;
    }

    /**
     * Send OTP template via Wacto API.
     */
    public function sendMsgOTP($otp, $phone, $bookingId, $customerId, $brandOwnerId, $adminId, $recipientType = 'Customer')
    {
        $startTime = microtime(true);
        $curl = curl_init();
        
        $postData = [
            "messaging_product" => "whatsapp",
            "recipient_type" => "individual",
            "to" => $phone,
            "type" => "template",
            "template" => [
                "name" => "flashsale_otp",
                "language" => [
                    "code" => "en"
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => (string)$otp
                            ]
                        ]
                    ],
                    [
                        "type" => "button",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => (string)$otp
                            ]
                        ],
                        "sub_type" => "url",
                        "index" => "0"
                    ]
                ]
            ]
        ];

        // LOG REQUEST payload BEFORE sending
        Log::info("WhatsApp OTP API Request - Before Sending", [
            'booking_id' => $bookingId,
            'recipient_type' => $recipientType,
            'recipient_number' => $phone,
            'template_name' => 'flashsale_otp',
            'api_payload' => $postData
        ]);

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer PXJAiU56dE615fHYpBoJSQ'
            ),
        ));

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        $executionTime = microtime(true) - $startTime;
        $responseData = json_decode($response, true);
        $messageId = $responseData['data'][0]['MaskId'] ?? 'N/A';

        // LOG RESPONSE payload AFTER sending (Customer OTP Response)
        Log::info("Customer OTP Response", [
            'booking_id' => $bookingId,
            'recipient_type' => $recipientType,
            'recipient_number' => $phone,
            'template_name' => 'flashsale_otp',
            'http_status' => $httpCode,
            'curl_error' => $curlError,
            'api_response' => $responseData ?: $response
        ]);

        $logData = [
            'booking_id' => $bookingId,
            'customer_id' => $customerId,
            'brand_owner_id' => $brandOwnerId,
            'admin_id' => $adminId,
            'template_name' => 'flashsale_otp',
            'recipient_number' => $phone,
            'api_payload' => $postData,
            'api_response' => $responseData ?: $response,
            'http_status' => $httpCode,
            'message_id' => $messageId,
            'timestamp' => now()->toDateTimeString(),
            'execution_time' => round($executionTime, 3) . 's'
        ];

        if ($response === false) {
            $logData['success_failed_reason'] = 'cURL Error: ' . $curlError;
            Log::error('WhatsApp OTP cURL failed', $logData);
            return ['success' => false, 'reason' => $curlError];
        } elseif ($httpCode !== 200) {
            $logData['success_failed_reason'] = 'HTTP Error Code: ' . $httpCode;
            Log::error('WhatsApp OTP API error', $logData);
            return ['success' => false, 'reason' => 'HTTP status ' . $httpCode];
        } elseif (isset($responseData['success']) && !$responseData['success']) {
            $logData['success_failed_reason'] = $responseData['statusDesc'] ?? 'API success false';
            Log::error('WhatsApp OTP API returned success false', $logData);
            return ['success' => false, 'reason' => $logData['success_failed_reason']];
        } elseif (isset($responseData['error'])) {
            $logData['success_failed_reason'] = $responseData['error']['message'] ?? 'API error';
            Log::error('WhatsApp OTP API returned error in body', $logData);
            return ['success' => false, 'reason' => $logData['success_failed_reason']];
        }

        Log::info('WhatsApp OTP sent successfully', $logData);
        return ['success' => true, 'response' => $responseData];
    }

    /**
     * Send standard templates via Wacto API.
     */
    public function sendMsg($msgData, $phone, $templateName, $bookingId, $customerId, $brandOwnerId, $adminId, $recipientType = 'Customer', $responseLogHeader = 'WhatsApp Response')
    {
        $startTime = microtime(true);
        $curl = curl_init();

        $parameters = [];
        foreach ($msgData as $param) {
            $parameters[] = ["type" => "text", "text" => str_replace(["\r", "\n"], ' ', (string)($param ?? ''))];
        }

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

        // LOG REQUEST payload BEFORE sending
        Log::info("WhatsApp API Request - Before Sending", [
            'booking_id' => $bookingId,
            'recipient_type' => $recipientType,
            'recipient_number' => $phone,
            'template_name' => $templateName,
            'api_payload' => $postData
        ]);

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer PXJAiU56dE615fHYpBoJSQ',
                'Content-Type: application/json'
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        $executionTime = microtime(true) - $startTime;
        $responseData = json_decode($response, true);
        $messageId = $responseData['data'][0]['MaskId'] ?? 'N/A';

        // LOG RESPONSE payload AFTER sending with exact requested names
        Log::info($responseLogHeader, [
            'booking_id' => $bookingId,
            'recipient_type' => $recipientType,
            'recipient_number' => $phone,
            'template_name' => $templateName,
            'http_status' => $httpCode,
            'curl_error' => $curlError,
            'api_response' => $responseData ?: $response
        ]);

        $logData = [
            'booking_id' => $bookingId,
            'customer_id' => $customerId,
            'brand_owner_id' => $brandOwnerId,
            'admin_id' => $adminId,
            'template_name' => $templateName,
            'recipient_number' => $phone,
            'api_payload' => $postData,
            'api_response' => $responseData ?: $response,
            'http_status' => $httpCode,
            'message_id' => $messageId,
            'timestamp' => now()->toDateTimeString(),
            'execution_time' => round($executionTime, 3) . 's'
        ];

        if ($response === false) {
            $logData['success_failed_reason'] = 'cURL Error: ' . $curlError;
            Log::error('WhatsApp API cURL failed', $logData);
            return false;
        } elseif ($httpCode !== 200) {
            $logData['success_failed_reason'] = 'HTTP Error Code: ' . $httpCode;
            Log::error('WhatsApp API error', $logData);
            return false;
        } elseif (isset($responseData['success']) && !$responseData['success']) {
            $logData['success_failed_reason'] = $responseData['statusDesc'] ?? 'API success false';
            Log::error('WhatsApp API returned success false', $logData);
            return false;
        } elseif (isset($responseData['error'])) {
            $logData['success_failed_reason'] = $responseData['error']['message'] ?? 'API error';
            Log::error('WhatsApp API returned error in body', $logData);
            return false;
        }

        Log::info('WhatsApp sent successfully', $logData);
        return true;
    }
}

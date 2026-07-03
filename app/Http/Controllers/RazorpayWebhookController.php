<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET');
        $webhookSignature = $request->header('X-Razorpay-Signature');

        $payload = $request->getContent();

        try {
            $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            
            // Verify webhook signature
            $api->utility->verifyWebhookSignature($payload, $webhookSignature, $webhookSecret);

            $event = json_decode($payload, true);

            // Handle payment captured event
            if ($event['event'] === 'payment.captured') {
                $payment = $event['payload']['payment']['entity'];
                $orderId = $payment['order_id'];

                // Update your database
                ServiceRequest::where('razorpay_order_id', $orderId)
                    ->update([
                        'razorpay_payment_id' => $payment['id'],
                        'status' => 'completed'
                    ]);
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Webhook error: '.$e->getMessage());
            return response()->json(['error' => 'Invalid webhook'], 400);
        }
    }
}
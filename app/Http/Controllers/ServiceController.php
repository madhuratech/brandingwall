<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function showForm()
    {
        return view('services.form');
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'service' => 'required|string'
        ]);

        $amount = $request->amount * 100; // Convert to paise

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $order = $api->order->create([
                'amount' => $amount,
                'currency' => 'INR',
                'receipt' => 'order_'.time(),
                'payment_capture' => 1
            ]);

            // Save the order details temporarily
            $serviceRequest = ServiceRequest::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'service' => $request->service,
                'amount' => $request->amount,
                'razorpay_order_id' => $order->id,
                'status' => 'created'
            ]);

            return response()->json([
                'id' => $order->id,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'service_request_id' => $serviceRequest->id
            ]);

        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed: '.$e->getMessage());
            return response()->json(['error' => 'Error creating order. Please try again.'], 500);
        }
    }

    public function handlePaymentSuccess(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
            'service_request_id' => 'required|exists:service_requests,id'
        ]);

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            // Verify the payment signature
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Update the service request
            $serviceRequest = ServiceRequest::find($request->service_request_id);
            $serviceRequest->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'status' => 'completed'
            ]);

            // Send email notification, etc.
            // $this->sendConfirmationEmail($serviceRequest);

            return response()->json(['success' => true, 'message' => 'Payment successful!']);

        } catch (\Exception $e) {
            Log::error('Payment verification failed: '.$e->getMessage());
            return response()->json(['error' => 'Payment verification failed.'], 400);
        }
    }

    public function handlePaymentFailure(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'service_request_id' => 'required|exists:service_requests,id'
        ]);

        // Update the service request status
        ServiceRequest::where('id', $request->service_request_id)
            ->where('razorpay_order_id', $request->razorpay_order_id)
            ->update(['status' => 'failed']);

        return response()->json(['message' => 'Payment failed. Please try again.']);
    }
}
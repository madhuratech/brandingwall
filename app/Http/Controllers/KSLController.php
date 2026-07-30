<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class KSLController extends Controller
{
    public function ksl_registration()
    {
        $categories = DB::table('categories')->pluck('name');
        $allAreas = DB::table('groups')->pluck('area');
        $multiRegistrationCategories = ['Ready-To-Eat-Food'];
        
        $areaCounts = DB::table('ksl_registrations')
            ->select('location', DB::raw('count(*) as count'))
            ->where('payment_status', 'Success')
            ->groupBy('location')
            ->pluck('count', 'location');
        
        $availableAreas = $allAreas->reject(function ($area) use ($areaCounts) {
            $count = $areaCounts[$area] ?? 0;
            return $count >= 20;
        });

        $plans = DB::table('ksl_memberships')->get();
        
        return response()
            ->view('user.auth.landing', [
                'areas' => $availableAreas->values(),
                'categories' => $categories,
                'multiRegistrationCategories' => $multiRegistrationCategories,
                'plans' => $plans
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    }

    public function getAvailableAreas(Request $request) 
    {
        $category = $request->input('category');
        $allAreas = DB::table('groups')->pluck('area');
        $multiRegistrationCategories = ['Ready-To-Eat-Food'];
        
        $areaCounts = DB::table('ksl_registrations')
            ->select('location', DB::raw('count(*) as count'))
            ->where('payment_status', 'Success')
            ->groupBy('location')
            ->pluck('count', 'location');
        
        $availableAreas = $allAreas->map(function ($area) use ($areaCounts) {
            $count = $areaCounts[$area] ?? 0;
            
            // Check if full (20+ registrations)
            $isFull = $count >= 20;
            
            if ($isFull) {
                return null;
            }
            
            return [
                'name' => $area,
                'total' => 20,
                'booked' => $count,
                'available' => 20 - $count
            ];
        })->filter()->values();
        
        return response()->json($availableAreas);
    }

    public function getAllAreas()
    {
        try {
            $areas = DB::table('groups')
                    ->select('area')
                    ->distinct()
                    ->pluck('area');
            
            $areaCounts = DB::table('ksl_registrations')
                ->select('location', DB::raw('count(*) as count'))
                ->groupBy('location')
                ->pluck('count', 'location');
            
            $result = $areas->map(function ($area) use ($areaCounts) {
                $count = $areaCounts[$area] ?? 0;
                return [
                    'name' => $area,
                    'total' => 20,
                    'booked' => $count,
                    'available' => 20 - $count
                ];
            });

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch areas', 'message' => $e->getMessage()], 500);
        }
    }

    public function calculateFees(Request $request)
    {
        $plan = DB::table('ksl_memberships')->where('id', $request->plan_id)->first();
        if (!$plan) return response()->json(['error' => 'Plan not found'], 404);

        $gst = $plan->offer_fee * 0.18;
        $total = $plan->offer_fee + $gst;

        return response()->json([
            'offer_fee' => $plan->offer_fee,
            'gst' => $gst,
            'total' => $total
        ]);
    }

    public function initiatePayment(Request $request)
    {
        \Log::info('KSL Registration Initiated', $request->all());
        
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'category' => 'required',
            'location' => 'required',
            'plan_id' => 'required|exists:ksl_memberships,id'
        ]);

        if ($validator->fails()) {
            \Log::error('KSL Registration Validation Failed', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Validate slots
            $currentCount = DB::table('ksl_registrations')->where('location', $request->location)->count();
            if ($currentCount >= 20) {
                throw new \Exception('Registration Closed. No slots available for this location.');
            }

            // Validate Category Duplicate
            if ($request->category !== 'Ready-To-Eat-Food') {
                $exists = DB::table('ksl_registrations')
                    ->where(function ($query) use ($request) {
                        $query->where('name', $request->name)
                              ->orWhere('phone', $request->phone)
                              ->orWhere('email', $request->email);
                    })
                    ->exists();
                
                \Log::info('Duplicate Query Result', ['exists' => $exists, 'category' => $request->category, 'name' => $request->name, 'phone' => $request->phone, 'email' => $request->email]);
                    
                if ($exists) {
                    throw new \Exception('Only one outlet registration is allowed for this category.');
                }
            }

            $plan = DB::table('ksl_memberships')->where('id', $request->plan_id)->first();
            $gst = $plan->offer_fee * 0.18;
            $totalAmount = $plan->offer_fee + $gst;

            \Log::info('Calculated Amounts', [
                'fee' => $plan->offer_fee,
                'gst' => $gst,
                'total' => $totalAmount
            ]);

            $registrationId = DB::table('ksl_registrations')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'location' => $request->location,
                'category' => $request->category,
                'ksl_membership_id' => $plan->id,
                'amount_paid' => $totalAmount,
                'payment_status' => 'Pending',
                'registration_status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::table('ksl_payments')->insert([
                'ksl_registration_id' => $registrationId,
                'amount' => $plan->offer_fee,
                'gst' => $gst,
                'total_amount' => $totalAmount,
                'payment_status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            
            $orderData = [
                'receipt'         => (string) $registrationId,
                'amount'          => $totalAmount * 100,
                'currency'        => 'INR'
            ];
            
            $razorpayOrder = $api->order->create($orderData);
            \Log::info('Razorpay Order Created', ['order_id' => $razorpayOrder['id']]);

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $razorpayOrder['id'],
                'amount' => $totalAmount * 100,
                'registration_id' => $registrationId,
                'plan_name' => $plan->duration,
                'key' => env('RAZORPAY_KEY'),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('KSL Payment Exception', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function paymentSuccess(Request $request)
    {
        $registration_id = $request->registration_id;
        
        DB::beginTransaction();
        try {
            \Log::info('KSL Payment Success Initiated', $request->all());

            // Verify Signature First
            if (!$request->razorpay_payment_id || !$request->razorpay_order_id || !$request->razorpay_signature) {
                throw new \Exception('Invalid Payment Callback. Missing parameters.');
            }

            $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            
            $attributes = array(
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            );
            
            $api->utility->verifyPaymentSignature($attributes);
            \Log::info('Razorpay Signature Verified', ['registration_id' => $registration_id]);

            $registration = DB::table('ksl_registrations')->where('id', $registration_id)->first();
            if (!$registration) {
                throw new \Exception('Registration not found.');
            }

            $plan = DB::table('ksl_memberships')->where('id', $registration->ksl_membership_id)->first();

            if ($registration->payment_status !== 'Success') {
                $registrationNumber = 'KSL' . date('Ymd') . rand(1000, 9999);
                
                $slotsBefore = DB::table('ksl_registrations')->where('location', $registration->location)->where('payment_status', 'Success')->count();
                \Log::info('Slot Count Before Update', ['location' => $registration->location, 'count' => $slotsBefore]);

                DB::table('ksl_registrations')->where('id', $registration_id)->update([
                    'payment_status' => 'Success',
                    'registration_status' => 'Confirmed',
                    'registration_number' => $registrationNumber,
                    'membership_start_date' => now(),
                    'membership_end_date' => now()->addMonths($plan->duration_months),
                    'updated_at' => now()
                ]);

                $slotsAfter = DB::table('ksl_registrations')->where('location', $registration->location)->where('payment_status', 'Success')->count();
                \Log::info('Registration Confirmed & Slot Count After Update', ['location' => $registration->location, 'count' => $slotsAfter]);

                DB::table('ksl_payments')->where('ksl_registration_id', $registration_id)->update([
                    'payment_status' => 'Success',
                    'payment_id' => $request->razorpay_payment_id,
                    'payment_date' => now(),
                    'updated_at' => now()
                ]);
                
                // Fire notification events here
                \Log::info('Notifications Sent', ['registration_id' => $registration_id]);
            }

            DB::commit();

            return response()->json(['success' => true, 'redirect_url' => route('ksl.success', ['id' => $registration_id])]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('KSL Payment Success Exception', ['message' => $e->getMessage(), 'line' => $e->getLine()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function kslSuccess($id)
    {
        $registration = DB::table('ksl_registrations')->where('id', $id)->first();
        if (!$registration || $registration->payment_status !== 'Success') {
            return redirect()->route('ksl.registration');
        }

        $plan = DB::table('ksl_memberships')->where('id', $registration->ksl_membership_id)->first();
        $payment = DB::table('ksl_payments')->where('ksl_registration_id', $id)->first();

        return view('user.auth.ksl_success', compact('registration', 'plan', 'payment'));
    }
}
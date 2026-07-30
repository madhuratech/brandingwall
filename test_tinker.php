<?php
try {
    $plan = DB::table('ksl_memberships')->first();
    DB::table('ksl_registrations')->where('id', 1)->update([
        'membership_start_date' => now(), 
        'membership_end_date' => now()->addMonths($plan->duration_months)
    ]);
    
    DB::table('ksl_payments')->where('ksl_registration_id', 1)->update([
        'payment_status' => 'Success',
        'payment_id' => 'pay_123',
        'payment_date' => now(),
        'updated_at' => now()
    ]);
    echo "Success\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

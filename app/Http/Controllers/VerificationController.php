<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * SEND OTP
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'type' => 'required|in:phone,email',
            'value' => 'required'
        ]);

        $type = $request->input('type');
        $value = $request->input('value');

        // 🔐 Generate OTP
        $otp = rand(100000, 999999);

        // ⏱ Save in session for patient intake
        session()->put('otp_code', $otp);
        session()->put('otp_type', $type);
        session()->put('otp_value', $value);
        session()->put('otp_expires_at', now()->addMinutes(5));

        /*
        |--------------------------------------------------------------------------
        | SEND OTP (REAL INTEGRATION)
        |--------------------------------------------------------------------------
        */

        if ($type === 'phone') {
            Log::info("OTP for phone ({$value}): {$otp}");

            // 🔥 Twilio (Uncomment when ready)
            /*
            $twilio = new \Twilio\Rest\Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
            $twilio->messages->create($value, [
                'from' => env('TWILIO_PHONE'),
                'body' => "Your OTP is {$otp}"
            ]);
            */
        } else {
            Log::info("OTP for email ({$value}): {$otp}");

            // 🔥 Real Email Integration
            \Illuminate\Support\Facades\Mail::raw("Your clinic verification code is: {$otp}", function ($message) use ($value) {
                $message->to($value)->subject('Clinic Verification Code');
            });
        }

        return response()->json([
            'success' => true,
            'message' => "OTP sent successfully",
            'debug_otp' => $otp // remove in production
        ]);
    }

    /**
     * VERIFY OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'type' => 'required|in:phone,email',
            'code' => 'required'
        ]);

        if (!session()->has('otp_code')) {
            return response()->json(['success' => false, 'message' => 'No OTP found'], 400);
        }

        // ⏱ Check expiry
        if (now()->isAfter(session('otp_expires_at'))) {
            session()->forget(['otp_code', 'otp_type', 'otp_value', 'otp_expires_at']);
            return response()->json(['success' => false, 'message' => 'OTP expired'], 400);
        }

        // ❌ Wrong OTP
        if (session('otp_code') != $request->code || session('otp_type') != $request->type) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP'], 400);
        }

        // 🔄 Clear OTP
        session()->forget(['otp_code', 'otp_type', 'otp_value', 'otp_expires_at']);

        // ✅ We can set a session flag indicating this type was verified
        if ($request->type === 'phone') {
            session()->put('phone_verified', true);
        } else {
            session()->put('email_verified', true);
        }

        return response()->json([
            'success' => true,
            'message' => ucfirst($request->type) . " verified successfully"
        ]);
    }
}

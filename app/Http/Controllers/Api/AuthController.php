<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller {

    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|string',
            'address'  => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('profiles', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile' => $request->mobile,
            'address' => $request->address,
            'profile_image' => $path,
            'is_verified' => false, // User must verify OTP first
        ]);

        // Auto-trigger OTP for Signup
        $this->generateAndSendOtp($request->email);

        return response()->json([
            'message' => 'Account Created! Please verify your email.',
            'user' => $user
        ]);
    }

    public function login(Request $request) {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid Login'], 401);
        }

        // Prevent login if not verified via OTP
        if (!$user->is_verified) {
            return response()->json(['message' => 'Please verify your account first'], 403);
        }

        $token = $user->createToken('spicy_meal_token')->plainTextToken;
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    // Shared logic for Signup and Forgot Password
    public function sendOtp(Request $request) {
        $request->validate(['email' => 'required|email']);

        $this->generateAndSendOtp($request->email);

        return response()->json(['message' => 'Verification code sent to email']);
    }

    private function generateAndSendOtp($email) {
        $code = rand(1000, 9999);

        DB::table('password_otps')->updateOrInsert(
            ['email' => $email],
            ['otp_code' => $code, 'created_at' => now()]
        );

        Mail::raw("Your Spicy Meal verification code is: $code", function($m) use ($email) {
            $m->to($email)->subject('Verification Code');
        });
    }

    public function verifyOtp(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $check = DB::table('password_otps')
            ->where('email', $request->email)
            ->where('otp_code', $request->otp)
            ->first();

        if ($check) {
            // Mark user as verified if they just signed up
            User::where('email', $request->email)->update(['is_verified' => true]);
            return response()->json(['message' => 'Verified']);
        }

        return response()->json(['message' => 'Invalid OTP'], 400);
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_otps')->where('email', $request->email)->delete();

        return response()->json(['message' => 'Password Updated Successfully']);
    }
}

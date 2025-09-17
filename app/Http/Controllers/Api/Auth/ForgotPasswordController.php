<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Auth\ForgetPasswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    public function forget(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::query()
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return error_response('We can not find a user with that e-mail address.', [], 404);
        }

        // Generate a unique token
        $token = Str::random(60) . microtime();

        // Check if the email already exists in the password reset tokens table
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        // Update or insert the password reset token
        $data = [
            'token' => $token,
            'created_at' => Carbon::now()
        ];

        if ($passwordReset) {
            DB::table('password_reset_tokens')->where('email', $request->email)->update($data);
        } else {
            $data['email'] = $request->email;
            DB::table('password_reset_tokens')->insert($data);
        }

        // Send the reset password email
        Mail::to($user->email)->send((new ForgetPasswordMail($user, $token))
            ->onQueue('high-priority'));

        return success_response('Reset link sent successfully');
    }

    public function reset(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
            'password' => 'required|confirmed',
        ]);

        $verifyToken = DB::table('password_reset_tokens')
            ->where('token', $request->get('token'))
            ->first();

        if (!$verifyToken) {
            return error_response('Invalid token' , [], 400);
        }

        if (Carbon::parse($verifyToken->created_at)->diffInMinutes(Carbon::now()) >= 15) {
            return error_response('Token expired');
        }

        User::query()
            ->where('email', $verifyToken->email)
            ->update(['password' => Hash::make($request->get('password'))]);

        DB::table('password_reset_tokens')
            ->where('token', $verifyToken->token)
            ->delete();

        return success_response('Password updated successfully.');
    }

}
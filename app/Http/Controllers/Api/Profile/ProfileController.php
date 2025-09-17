<?php

namespace App\Http\Controllers\Api\Profile;

use App\Http\Controllers\Controller;
use App\Mail\Auth\UserVerifyMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller {
    public function index(): JsonResponse {
        return success_response( 'Data Fetch Successfully', auth()->user() );
    }

    public function update( Request $request ): JsonResponse {

        $validator = Validator::make( $request->all(), [
            'name'            => 'required',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:3175',
        ] );

        if ( $validator->fails() ) {
            return error_response( 'Validation Error.', $validator->errors() );
        }

        $user = auth()->user();

        if ( !$user ) {
            return error_response( "User Not found", null, 404 );
        }

        $user->update( $request->all() );

        if ( $request->hasFile( 'profile_picture' ) ) {
            upload_media( $user, $request, 'profile_picture', 'profile_picture' );
        }

        return success_response( 'Profile Updated Successfully' );
    }

    /**
     * @throws ValidationException
     */
    public function updatePassword( Request $request ): JsonResponse {
        $validator = Validator::make( $request->all(), [
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ] );

        if ( $validator->fails() ) {
            return error_response( 'Validation Error.', $validator->errors(), 422 );
        }

        if ( !Hash::check( $request->current_password, auth()->user()->password ) ) {
            return error_response( 'The current password is incorrect.', null, 422 );
        }

        auth()->user()->update( [
            'password' => Hash::make( $request->get( 'password' ) ),
        ] );

        return success_response( 'Password updated successfully.', null, 200 );
    }

    public function verifyEmail( Request $request ): JsonResponse {
        $request->validate( [
            'token' => 'required',
        ] );

        try {
            $decrypt = decrypt( $request->token );

            $user = User::query()->where( 'id', $decrypt )->first();

            if ( !$user ) {
                return error_response( "User Not found", null, 404 );
            }

            if ( $user->email_verified_at ) {
                return error_response( 'User already verified', null, 400 );

            }

            $user->markEmailAsVerified();

            return success_response( 'Email verified successfully', null, 200 );

        } catch ( \Exception $e ) {
            Log::error( $e );
            return error_response( "Invalid Token" );

        }

    }

    public function resendVerificationMail(): JsonResponse {
        try {
            $user = auth()->user();

            if ( $user->email_verified_at ) {
                return error_response( 'User already verified', null, 400 );
            }

            Mail::to( $user->email )->send( ( new UserVerifyMail( $user ) )->onQueue( 'high-priority' ) );

            return success_response( 'Verification email sent successfully' );

        } catch ( \Exception $e ) {
            Log::error( $e );
            return error_response( 'Failed to send verify email', null, 500 );

        }

    }

    public function deleteAccount( Request $request ): JsonResponse {
        // Need to store user feedback why they are deleting their account

        // $user = auth()->user();
        // $user->delete();

        return success_response( 'Account deleted successfully' );
    }

}

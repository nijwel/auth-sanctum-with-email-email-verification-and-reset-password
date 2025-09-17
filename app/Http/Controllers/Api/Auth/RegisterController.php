<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Auth\UserVerifyMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller {

    public function register( Request $request ): \Illuminate\Http\JsonResponse {

        $validator = Validator::make( $request->all(), [
            'name'             => 'required',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required',
            'confirm_password' => 'required|same:password',
        ] );

        if ( $validator->fails() ) {
            return error_response( 'Validation Error.', $validator->errors() );
        }

        $data             = $request->all();
        $data['password'] = Hash::make( $data['password'] );

        $user = User::create( $data );

        if ( $request->hasFile( 'profile_picture' ) ) {
            $user->addMediaFromRequest( 'profile_picture' )
                ->usingFileName( uniqid( 'profile_picture_', true ) . '.' . $request->file( 'profile_picture' )->getClientOriginalExtension() )
                ->toMediaCollection( 'profile_picture' );
        }

        Auth::login( $user );

        $access_token = $user->createToken( "{$user->email}-AuthToken" )->plainTextToken;

        Mail::to( $user->email )->send( ( new UserVerifyMail( $user ) )->onQueue( 'high-priority' ) );

        return success_response( 'Registration successfully', [
            'access_token' => $access_token,
            'user'         => $user,
        ] );
    }

}

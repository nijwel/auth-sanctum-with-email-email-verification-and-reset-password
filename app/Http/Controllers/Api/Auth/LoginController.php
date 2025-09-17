<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller {

    public function login( Request $request ): \Illuminate\Http\JsonResponse {
        $validator = Validator::make( $request->all(), [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ] );

        if ( $validator->fails() ) {
            return error_response( 'Validation Error.', $validator->errors() );
        }

        if ( Auth::attempt( $request->only( 'email', 'password' ) ) ) {
            $user  = Auth::user();
            $token = $user->createToken( "{$user->email}-AuthToken" )->plainTextToken;

            return success_response( 'Login successfully', [
                'access_token' => $token,
                'user'         => $user,
            ] );
        }

        return error_response( 'Invalid credentials', null, 401 );
    }

    public function logout( Request $request ): \Illuminate\Http\JsonResponse {

        $request->user()->currentAccessToken()->delete();

        return success_response( 'Logout successfully' );
    }

}

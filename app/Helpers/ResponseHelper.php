<?php

if ( !function_exists( 'api_response_message' ) ) {
    function api_response_message( int $code ): string {
        $messages = [
            200 => 'OK',
            201 => 'Created',
            202 => 'Accepted',
            204 => 'No Content',

            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            409 => 'Conflict',
            422 => 'Unprocessable Entity',
            429 => 'Too Many Requests',

            500 => 'Internal Server Error',
            503 => 'Service Unavailable',
        ];

        return $messages[$code] ?? 'Unknown Status';
    }
}

if ( !function_exists( 'success_response' ) ) {
    function success_response( string $message = '', $data = null, int $code = 200 ): \Illuminate\Http\JsonResponse {
        return response()->json( [
            'success' => true,
            'code'    => $code,
            'message' => $message ?: api_response_message( $code ),
            'result'  => $data,
        ], $code );
    }
}

if ( !function_exists( 'error_response' ) ) {
    function error_response( string $message = '', $data = null, int $code = 400 ): \Illuminate\Http\JsonResponse {
        return response()->json( [
            'success' => false,
            'code'    => $code,
            'message' => $message ?: api_response_message( $code ),
            'result'  => $data,
        ], $code );
    }
}
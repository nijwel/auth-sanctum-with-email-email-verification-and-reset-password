<?php

namespace App\Mail\Auth;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserVerifyMail extends Mailable {
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct( protected User $user ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope {
        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address( 'no-reply@meety.com', 'Meety Verification' ),
            subject: 'User Verification Email',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content {
        $encrypt = encrypt( $this->user->id );
        $url     = config( "app.frontend_url" ) . "/email/verification?token=$encrypt";

        return new Content(
            view: 'email.verifyEmail',
            with: [
                'url'  => $url,
                'user' => $this->user,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array {
        return [];
    }
}

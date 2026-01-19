<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Illuminate\Mail\Mailables\Address;

class UserRegisterMail extends Mailable
{
	use Queueable, SerializesModels;

	// public array $contact;

	/**
	 * Create a new message instance.
	 */
	public function __construct(public User $user)
	{
		// $this->contact['name'] = 'Alexandre Cardoso';
		// $this->contact['email'] = 'email@contato.com.br';
	}

	/**
	 * Get the message envelope.
	 */
	public function envelope(): Envelope
	{
		return new Envelope(
			new Address('email@email.com.br', 'Alexandre Cardoso'),
			to: $this->user->email,
			subject: 'User Register Mail',
		);
	}

	/**
	 * Get the message content definition.
	 */
	public function content(): Content
	{
		return new Content(
			view: 'mail.register',
		);
	}

	/**
	 * Get the attachments for the message.
	 *
	 * @return array<int, \Illuminate\Mail\Mailables\Attachment>
	 */
	public function attachments(): array
	{
		return [];
	}
}

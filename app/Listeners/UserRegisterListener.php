<?php

namespace App\Listeners;

use App\Events\UserRegisterEvent;
use App\Mail\UserRegisterMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Throwable;
use Illuminate\Support\Facades\Log;

class UserRegisterListener implements ShouldQueue
{
	public $queue = 'register';

	public $delay = 5;

	public $connection = 'database';

	public $tries = 3;

	public $backoff = [5, 6, 7];
	/**
	 * Create the event listener.
	 */
	public function __construct()
	{
		//
	}

	public function failed(UserRegisterEvent $event, Throwable $th)
	{
		Log::channel('register')->error('Falha ao enviar email', [
			'user_id' => $event->user->id,
			'message' => $th->getMessage(),
		]);
	}

	/**
	 * Handle the event.
	 */
	public function handle(UserRegisterEvent $event): void
	{
		Mail::send(new UserRegisterMail($event->user));
	}
}

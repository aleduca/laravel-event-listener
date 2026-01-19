<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\User;
use App\Mail\UserRegisterMail;
use Illuminate\Support\Facades\Mail;

class UserRegisterJob implements ShouldQueue
{
	use Queueable;

	public $tries = 3;

	public $backoff = [5, 6, 7];

	/**
	 * Create a new job instance.
	 */
	public function __construct(public User $user)
	{
		$this->onQueue('register');
		$this->onConnection('database');
		$this->delay(5);
	}

	// public static function tries()
	// {
	// 	return 2;
	// }

	// public function backoff()
	// {
	// 	return [5, 7];
	// }

	public function failed(Throwable $th)
	{
		Log::channel('register')->error('Falha ao enviar email', [
			'user_id' => $this->user->id,
			'message' => $th->getMessage(),
		]);
	}


	/**
	 * Execute the job.
	 */
	public function handle(): void
	{
		Mail::send(new UserRegisterMail($this->user));
	}
}

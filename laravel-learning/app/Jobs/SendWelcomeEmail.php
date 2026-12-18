<?php

namespace App\Jobs;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
     use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected User $user;
    public $tries = 3;
    public $backoff = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail:raw(
            'Welcome to our app!',
            function($message){
                $message->to($this->user->email)
                ->subject('Welcome Email');
            }
        );
    }

    public function failed(?Throwable $exception): void
    {
        // Log the failure
        logger()->error(
            'Welcome email failed: ' . $exception?->getMessage()
        );
    }
}

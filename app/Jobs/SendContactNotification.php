<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Contact $contact)
    {
        sleep(3);
        Log::info("New message from {$this->contact->name}", [
            'contact_id' => $this->contact->id, 
        ]);
    }

    /**
     * Execute the job.
     */
    public int $tries = 2;

    public function handle(): void
    {
        throw new \Exception("Simulation failed");
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Failed job: '.$e->getMessage());
    }
}

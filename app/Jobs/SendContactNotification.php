<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        Log::info("Notifikasi pesan baru dari: {$this->contact->email}");
    }

    public function failed(\Throwable $e): void
    {
        Log::error("Job gagal untuk pesan ID {$this->contact->id}: ".$e->getMessage());
    }
}

<?php

namespace App\Jobs;

use App\Services\TxtBoxSmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBarangaySmsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */

    protected array $contactNumbers;
    protected string $message;

    public function __construct(array $contactNumbers, string $message)
    {
        //
        $this->contactNumbers = $contactNumbers;
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(TxtBoxSmsService $sms): void
    {
        //
        $sms->sendBulk($this->contactNumbers, $this->message, 'barangay');
    }
}

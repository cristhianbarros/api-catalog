<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\OrderConfirmationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderEmail implements ShouldQueue
{
    public string $connection = 'redis';

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        Mail::to('buyer@example.com')->send(new OrderConfirmationMail($event->order));
    }
}

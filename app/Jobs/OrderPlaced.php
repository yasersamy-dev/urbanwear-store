<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Notifications\OrderPlacedNotification;
use App\Models\Order;


class OrderPlaced implements ShouldQueue
{
    use Queueable;

    // public $tries = 5 ;
    // public $maxExceptions = 3;
    // public $backoff= [3,5,6];
    public function __construct(
        // public Order $order
    )
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        throw new \Exception('task faild');
        // sleep(5);
        Log::info("Task Faild" );
        // $this->order->user->notify(new OrderPlacedNotification($this->order));
    }
}

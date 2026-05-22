<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PriceChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Listing $listing,
        private readonly float $oldPrice,
        private readonly float $newPrice,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $direction = $this->newPrice < $this->oldPrice ? 'dropped' : 'increased';
        $currency = $this->listing->currency;

        return (new MailMessage)
            ->subject('Price '.$direction.': '.($this->listing->title ?? 'OLX listing'))
            ->line(($this->listing->title ?? 'A listing you follow').' has a new price.')
            ->line('Old price: '.number_format($this->oldPrice, 2).' '.$currency)
            ->line('New price: '.number_format($this->newPrice, 2).' '.$currency)
            ->action('View listing', $this->listing->url);
    }
}

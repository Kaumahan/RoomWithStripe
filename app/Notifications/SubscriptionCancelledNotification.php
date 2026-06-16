<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionCancelledNotification extends Notification
{
    use Queueable;

    public function __construct(
        private string $reason,
        private int    $failureCount = 0,
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Subscription Cancelled — Room Rental')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your room rental subscription has been **automatically cancelled** after {$this->failureCount} failed payment attempts.")
            ->line('Your room has been released and is now available to other tenants.')
            ->line('We hope to have you back. You can subscribe again at any time.')
            ->action('View Available Rooms', route('subscription.index'))
            ->line('Thank you for being with us.');
    }
}
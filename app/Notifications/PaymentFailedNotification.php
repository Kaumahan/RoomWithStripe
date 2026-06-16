<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentFailedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private int $failureCount,
        private int $maxFailures,
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $remaining = $this->maxFailures - $this->failureCount;

        $message = (new MailMessage)
            ->subject('⚠️ Payment Failed — Action Required')
            ->greeting("Hello {$notifiable->name},")
            ->line("We were unable to process your payment (attempt {$this->failureCount} of {$this->maxFailures}).");

        if ($remaining > 0) {
            $message->line("You have **{$remaining} attempt(s)** remaining before your subscription is automatically cancelled.")
                    ->action('Update Payment Method', route('subscription.billing-portal'));
        } else {
            $message->line('**This was your final attempt. Your subscription has been automatically cancelled.**')
                    ->line('Your room assignment has been released.')
                    ->action('Resubscribe', route('subscription.index'));
        }

        return $message->line('If you have any questions, please contact support.');
    }
}
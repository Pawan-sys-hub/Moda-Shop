<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderDelivered extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Order Was Delivered — ' . $this->order->formatted_id)
            ->greeting('Hello, ' . $notifiable->name . '!')
            ->line('Your order **' . $this->order->formatted_id . '** has been delivered.')
            ->line('We hope you love your purchase! If there are any issues, you can request a return within 30 days.')
            ->action('View Order', url('/orders'))
            ->line('Leave a review and let us know how we did!');
    }
}

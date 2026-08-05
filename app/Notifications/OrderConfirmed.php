<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmed extends Notification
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
            ->subject('Order Confirmed — ' . $this->order->formatted_id)
            ->greeting('Hello, ' . $notifiable->name . '!')
            ->line('Your order **' . $this->order->formatted_id . '** has been confirmed.')
            ->line('**Total:** Rs. ' . number_format($this->order->total_amount, 2))
            ->action('View Order', url('/orders/' . $this->order->id . '/confirmation'))
            ->line('Thank you for shopping with MODA!');
    }
}

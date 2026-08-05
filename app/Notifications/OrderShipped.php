<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderShipped extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Your Order Has Shipped — ' . $this->order->formatted_id)
            ->greeting('Great news, ' . $notifiable->name . '!')
            ->line('Your order **' . $this->order->formatted_id . '** is on its way.');

        if ($this->order->tracking_number) {
            $mail->line('**Tracking Number:** ' . $this->order->tracking_number);
        }

        return $mail
            ->action('Track Your Order', url('/track'))
            ->line('Estimated delivery: ' . optional($this->order->shippingMethod)->estimated_days . ' business days.');
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;
use Illuminate\Notifications\Messages\BroadcastMessage;
class orderCreatedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected Order $order)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $customerName = $notifiable->address->FullName ?? $notifiable->name ?? 'Valued Customer';
        $formattedTotal = config('app.currency', '$') . number_format($this->order->total ?? 0, 2);

        return (new MailMessage)
            ->subject('🎉 Order Confirmation #' . $this->order->number)
            ->greeting("Hello {$customerName},")
            ->line('**Thank you for your purchase!**')
            ->line("We are thrilled to let you know that your order **#{$this->order->number}** has been successfully received and is currently being processed.")
            ->line('---')
            ->line("**Order Total:** {$formattedTotal}")
            ->line('---')
            ->action('View Your Order', url('/dashboard/orders/' . $this->order->id))
            ->line('We will send you another update as soon as your order ships.')
            ->line('If you have any questions in the meantime, simply reply to this email. We\'re here to help!');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'success',
            'icon' => '🎉',
            'title' => 'Order Confirmed',
            'message' => "Your order #{$this->order->number} has been placed successfully.",
            'url' => url('/dashboard/orders/' . $this->order->id),
            'order_id' => $this->order->id,
            'amount' => config('app.currency', '$') . number_format($this->order->total ?? 0, 2),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'success',
            'icon' => '🎉',
            'title' => 'Order Confirmed',
            'message' => "Your order #{$this->order->number} has been placed successfully.",
            'url' => url('/dashboard/orders/' . $this->order->id),
            'order_id' => $this->order->id,
            'amount' => config('app.currency', '$') . number_format($this->order->total ?? 0, 2),
        ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

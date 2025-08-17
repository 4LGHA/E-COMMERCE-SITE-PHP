<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    /**
     * Create a new notification instance.
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Product Rejected - ' . $this->product->name)
            ->greeting('Product Review Update')
            ->line("Unfortunately, your product '{$this->product->name}' has been rejected.")
            ->line('Rejection reason: ' . $this->product->rejection_reason)
            ->line('You can edit your product and resubmit it for review.')
            ->action('Edit Product', route('vendor.products.edit', $this->product))
            ->line('If you have any questions, please contact our support team.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'product_rejected',
            'title' => 'Product Rejected',
            'message' => "Your product '{$this->product->name}' has been rejected.",
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'rejection_reason' => $this->product->rejection_reason,
            'rejected_at' => $this->product->rejected_at,
            'action_url' => route('vendor.products.edit', $this->product),
        ];
    }
}

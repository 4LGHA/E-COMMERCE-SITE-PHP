<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductApprovedNotification extends Notification implements ShouldQueue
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
            ->subject('Product Approved - ' . $this->product->name)
            ->greeting('Great news!')
            ->line("Your product '{$this->product->name}' has been approved and is now live on the platform.")
            ->line('Customers can now discover and purchase your product.')
            ->action('View Product', route('vendor.products.show', $this->product))
            ->line('Thank you for being part of our platform!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'product_approved',
            'title' => 'Product Approved',
            'message' => "Your product '{$this->product->name}' has been approved!",
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'approved_at' => $this->product->approved_at,
            'action_url' => route('vendor.products.show', $this->product),
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\Review;
use App\Models\ReviewReply;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class ReviewRepliedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Review $review,
        protected ReviewReply $reply,
        protected User $replier,
        protected string $roleLabel
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $product = $this->review->product;
        $productName = $product ? $product->name : 'a product';
        $url = $product
            ? route('products.show', $product) . '#review-' . $this->review->id
            : route('customer.reviews');

        return [
            'kind' => 'review_reply',
            'review_id' => $this->review->id,
            'reply_id' => $this->reply->id,
            'product_id' => $this->review->product_id,
            'product_name' => $productName,
            'replier_id' => $this->replier->id,
            'replier_name' => $this->replier->name,
            'replier_role' => $this->roleLabel,
            'reply_excerpt' => Str::limit($this->reply->comment, 110),
            'message' => "{$this->replier->name} ({$this->roleLabel}) replied to your review on {$productName}",
            'url' => $url,
        ];
    }
}

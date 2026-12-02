<?php

declare(strict_types=1);

namespace App\Models\Traits;

// A message of the panel: it is unread until an administrator opens it.
trait CanBeRead
{
    public function getMessage(): string
    {
        return $this->message ?? __('admin.messages.empty');
    }

    public function unread(): bool
    {
        return is_null($this->read_at);
    }

    public function markAsRead(): static
    {
        $this->update(['read_at' => now()]);

        /** @var static $message */
        $message = $this->fresh();

        return $message;
    }
}

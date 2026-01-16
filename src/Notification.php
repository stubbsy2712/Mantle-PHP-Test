<?php

namespace Mantledevelopment\PhpTest;

readonly class Notification implements NotificationInterface
{
    /**
    * @param NotificationType $type The channel to send the notification to ('email', 'sms', 'push'), only 'email' and 'sms' are currently supported.
    * @param string $recipient The recipient of the notification.
    * @param string $message The message content of the notification.
    */

    public function __construct(
        private NotificationType $type,
        private string           $recipient,
        private string           $message
    ) {
    }

    public function getType(): NotificationType
    {
        return $this->type;
    }

    public function getRecipient(): string
    {
        return $this->recipient;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
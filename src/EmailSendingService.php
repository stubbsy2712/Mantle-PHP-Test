<?php

namespace Mantledevelopment\PhpTest;

/**
 * Service for sending email notifications.
 */
class EmailSendingService implements SendingServiceInterface
{
    public function send(NotificationInterface $notification): SendResult
    {
        if (!$this->supportsNotificationType($notification->getType())) {
            throw new \InvalidArgumentException("Notification type '{$notification->getType()->name}' is not supported.");
        }
        $now = new \DateTime();
        $messageId = bin2hex(random_bytes(16));
        return new SendResult($now, null);
    }

    public function supportsNotificationType(NotificationType $type): bool
    {
        return match ($type) {
            NotificationType::Email => true,
            NotificationType::SMS => false,
            NotificationType::Push => false
        };
    }
}
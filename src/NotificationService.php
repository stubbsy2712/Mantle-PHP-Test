<?php

namespace Mantledevelopment\PhpTest;

use InvalidArgumentException;

class NotificationService implements NotificationServiceInterface
{
    public function sendNotification(NotificationInterface $notification): SendResult
    {
        if ($notification->getRecipient() == "") {
            throw new InvalidArgumentException("recipient can't be empty");
        }
        if ($notification->getMessage() == "") {
            throw new InvalidArgumentException("message can't be empty");
        }
        $service = $this->getService($notification->getType());
        return $service->send($notification);
    }

    protected function getService(NotificationType $type): SendingServiceInterface
    {
        switch ($type) {
            case NotificationType::Email:
                return new EmailSendingService();
            case NotificationType::SMS:
                return new SMSSendingService();
            default:
                throw new InvalidArgumentException("Unsupported channel: $type->name");
        }
    }
}
<?php

namespace Mantledevelopment\PhpTest;
use InvalidArgumentException;

interface NotificationServiceInterface
{
    /**
     * Send a notification to the specified channel.
     *
     * @param NotificationInterface $notification The notification to send.
     *
     * @return SendResult Returns the SendResult from the selected notificationService.
     * @throws InvalidArgumentException If the recipient is invalid.
     * @throws InvalidArgumentException If the message is blank.
     * @throws InvalidArgumentException If the channel is not supported.
     * @throws SendingException If there is an error sending the notification.
     */
    public function sendNotification(NotificationInterface $notification): SendResult;
}
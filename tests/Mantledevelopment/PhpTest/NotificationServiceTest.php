<?php

namespace Mantledevelopment\PhpTest;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class NotificationServiceTest extends TestCase
{
    private NotificationService $notificationSendingService;
    public function setUp(): void {
        $this->notificationSendingService = new NotificationService();
    }

    public function testSendEmail(): void {
        $notification = new Notification(NotificationType::Email, "testRecipient", "testMessage");
        $result = $this->notificationSendingService->sendNotification($notification);
        $this->assertTrue($result->isSuccess());
    }

    public function testSendSMS(): void {
        $notification = new Notification(NotificationType::SMS, "testRecipient", "testMessage");
        $result = $this->notificationSendingService->sendNotification($notification);
        $this->assertTrue($result->isSuccess());
    }

    public function testSendPush(): void {
        $this->expectException(InvalidArgumentException::class);
        $notification = new Notification(NotificationType::Push, "testRecipient", "testMessage");
        $result = $this->notificationSendingService->sendNotification($notification);
    }

    public function testSendEmailWithInvalidRecipient(): void {
        $this->expectException(InvalidArgumentException::class);
        $notification = new Notification(NotificationType::Email, "", "testMessage");
        $result = $this->notificationSendingService->sendNotification($notification);
    }

    public function testSendEmailWithInvalidMessage(): void {
        $this->expectException(InvalidArgumentException::class);
        $notification = new Notification(NotificationType::Email, "testRecipient", "");
        $result = $this->notificationSendingService->sendNotification($notification);
    }
}
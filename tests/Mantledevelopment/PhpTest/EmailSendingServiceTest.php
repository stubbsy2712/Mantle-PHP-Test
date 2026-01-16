<?php

namespace Mantledevelopment\PhpTest;
use PHPUnit\Framework\TestCase;

class EmailSendingServiceTest extends TestCase {
    private EmailSendingService $emailSendingService;
    public function setUp(): void {
        $this->emailSendingService = new EmailSendingService();
    }

    public function testSendEmail(): void {
        $notification = new Notification(NotificationType::Email, "testRecipient", "testMessage");
        $result = $this->emailSendingService->send($notification);
        $this->assertTrue($result->isSuccess());
    }

    public function testSendSMS(): void {
        $this->expectException(\InvalidArgumentException::class);
        $notification = new Notification(NotificationType::SMS, "testRecipient", "testMessage");
        $result = $this->emailSendingService->send($notification);
    }
}
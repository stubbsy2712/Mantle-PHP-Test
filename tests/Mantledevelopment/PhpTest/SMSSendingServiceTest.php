<?php

namespace Mantledevelopment\PhpTest;
use PHPUnit\Framework\TestCase;

class SMSSendingServiceTest extends TestCase
{
    private SMSSendingService $SMSSendingService;

    public function setUp(): void
    {
        $this->SMSSendingService = new SMSSendingService();
    }

    public function testSendEmail(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $notification = new Notification(NotificationType::Email, "testRecipient", "testMessage");
        $result = $this->SMSSendingService->send($notification);
    }

    public function testSendSMS(): void
    {
        $notification = new Notification(NotificationType::SMS, "testRecipient", "testMessage");
        $result = $this->SMSSendingService->send($notification);
        $this->assertTrue($result->isSuccess());
    }
}
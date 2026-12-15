<?php

namespace Tests;

use App\EmailService;
use PHPUnit\Framework\TestCase;

final class EmailServiceTest extends TestCase{

    private EmailService $emailService;

    protected function setUp(): void 
    {
        $this->emailService = new EmailService();
    }

    public function testEnviaEmail(): void
    {
        $this->assertSame('Enviando e-mail...', $this->emailService->dispararEmail());
    }

}
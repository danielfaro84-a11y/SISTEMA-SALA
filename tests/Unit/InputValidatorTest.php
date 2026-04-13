<?php

use PHPUnit\Framework\TestCase;

final class InputValidatorTest extends TestCase
{
    public function testEmailValido(): void
    {
        $this->assertTrue(InputValidator::validEmail('admin@dominio.com'));
    }

    public function testEmailInvalido(): void
    {
        $this->assertFalse(InputValidator::validEmail('admin@@dominio'));
    }

    public function testSenhaForteValida(): void
    {
        $reason = null;
        $this->assertTrue(InputValidator::strongPassword('Senha@2026', $reason));
        $this->assertNull($reason);
    }

    public function testSenhaForteInvalida(): void
    {
        $reason = null;
        $this->assertFalse(InputValidator::strongPassword('fraca', $reason));
        $this->assertNotNull($reason);
    }
}

<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Utils\Csrf;

final class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testLeJetonFait64CaracteresHexadecimaux(): void
    {
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', Csrf::generateToken());
    }

    public function testLeJetonResteLeMemePendantLaSession(): void
    {
        $this->assertSame(Csrf::generateToken(), Csrf::generateToken());
    }

    public function testUnBonJetonEstAccepte(): void
    {
        $token = Csrf::generateToken();

        $this->assertTrue(Csrf::validateToken($token));
    }

    public function testUnMauvaisJetonEstRefuse(): void
    {
        Csrf::generateToken();

        $this->assertFalse(Csrf::validateToken('faux-jeton'));
        $this->assertFalse(Csrf::validateToken(''));
        $this->assertFalse(Csrf::validateToken(null));
    }

    public function testRefuseSiAucunJetonNaEteGenere(): void
    {
        $this->assertFalse(Csrf::validateToken(str_repeat('a', 64)));
    }
}

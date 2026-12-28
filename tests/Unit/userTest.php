<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use SAE_PHP\models\User;

final class UserTest extends TestCase
{
    public function testLesGettersRendentLesValeursDuConstructeur(): void
    {
        $user = new User(3, 'alice', 'alice@example.com', 'hash', 120, 42.5);

        $this->assertSame(3, $user->getId());
        $this->assertSame('alice', $user->getUsername());
        $this->assertSame('alice@example.com', $user->getEmail());
        $this->assertSame('hash', $user->getPasswordHash());
        $this->assertSame(120, $user->getPoints());
        $this->assertSame(42.5, $user->getProgression());
    }

    public function testValeursParDefautPourUnNouvelUtilisateur(): void
    {
        $user = new User(null, 'bob', 'bob@example.com');

        $this->assertNull($user->getId());
        $this->assertNull($user->getPasswordHash());
        $this->assertSame(0, $user->getPoints());
        $this->assertSame(0.0, $user->getProgression());
    }
}

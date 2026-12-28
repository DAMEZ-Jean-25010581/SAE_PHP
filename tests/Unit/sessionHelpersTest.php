<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Utils\SessionHelpers;

final class SessionHelpersTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testPersonneNestConnecteAuDepart(): void
    {
        $this->assertFalse(SessionHelpers::isLogin());
    }

    public function testConnexionPuisDeconnexion(): void
    {
        SessionHelpers::login(['user_id' => 7, 'user_name' => 'alice']);

        $this->assertTrue(SessionHelpers::isLogin());
        $this->assertSame(['id' => 7, 'username' => 'alice'], $_SESSION['user']);

        SessionHelpers::logout();

        $this->assertFalse(SessionHelpers::isLogin());
    }

    public function testConnexionIgnoreeSansIdentifiant(): void
    {
        SessionHelpers::login(['user_name' => 'sans-id']);

        $this->assertFalse(SessionHelpers::isLogin());
    }

    public function testDeconnexionSansSessionNePlantePas(): void
    {
        SessionHelpers::logout();

        $this->assertFalse(SessionHelpers::isLogin());
    }
}

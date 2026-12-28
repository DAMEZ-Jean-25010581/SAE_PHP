<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use SAE_PHP\models\Exceptions\UserException;

final class UserExceptionTest extends TestCase
{
    /** @return UserException[] */
    private function toutesLesExceptions(): array
    {
        $exceptions = [];
        foreach ((new ReflectionClass(UserException::class))->getMethods(ReflectionMethod::IS_STATIC) as $method) {
            if ($method->isPublic() && $method->getNumberOfParameters() === 0
                && $method->getDeclaringClass()->getName() === UserException::class) {
                $exceptions[$method->getName()] = $method->invoke(null);
            }
        }
        return $exceptions;
    }

    public function testChaqueExceptionAUnMessageEtUnCode(): void
    {
        $exceptions = $this->toutesLesExceptions();
        $this->assertNotEmpty($exceptions);

        foreach ($exceptions as $nom => $exception) {
            $this->assertInstanceOf(UserException::class, $exception, $nom);
            $this->assertNotSame('', $exception->getMessage(), "$nom sans message");
            $this->assertGreaterThan(0, $exception->getCode(), "$nom sans code");
        }
    }

    public function testLesCodesSontUniques(): void
    {
        $codes = array_map(static fn (UserException $e): int => $e->getCode(), $this->toutesLesExceptions());

        $this->assertSame(count($codes), count(array_unique($codes)), 'deux exceptions partagent le même code');
    }
}

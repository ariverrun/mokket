<?php

declare(strict_types=1);

namespace Tests;

use Ariverrun\Mokket\Attribute\Mocked;
use function Ariverrun\Mokket\Util\mockof;
use PHPUnit\Framework\TestCase;
use Tests\Dependency\SimpleInterface;

final class FirstTest extends TestCase
{
    #[Mocked]
    private readonly SimpleInterface $simpleInterface;
    
    public function testSomething1(): void
    {
        $this->simpleInterface->voidMethodNoParams();
        $this->assertTrue(true);
    }

    public function testSomething2(): void
    {
        $expectedString = 'Hello';
        mockof($this->simpleInterface)
            ->method('returningStringMethodNoParams')
            ->willReturn($expectedString);
        $this->assertEquals(
            $expectedString,
            $this->simpleInterface->returningStringMethodNoParams()
        );
    }
}
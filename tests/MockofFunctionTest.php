<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Tests\Dependency\SimpleClass;
use Tests\Dependency\SimpleInterface;
use function Ariverrun\Mokket\Util\mockof;

final class MockofFunctionTest extends TestCase
{
    #[AllowMockObjectsWithoutExpectations]
    public function testMockofReturnsSameObjectWhenGivenMockObject(): void
    {
        $mock = $this->createMock(SimpleInterface::class);
        $this->assertSame($mock, mockof($mock));
    }

    public function testMockofReturnsMockObjectWhenGivenRegularObject(): void
    {
        $result = mockof(new SimpleClass());
        $this->assertInstanceOf(MockObject::class, $result);
    }

    public function testMockofReturnsMockOfSameType(): void
    {
        $result = mockof(new SimpleClass());
        $this->assertInstanceOf(SimpleClass::class, $result);
    }

    public function testMockofDoesNotReturnOriginalObjectInstance(): void
    {
        $object = new SimpleClass();
        $this->assertNotSame($object, mockof($object));
    }

    public function testMockofDoesNotCallOriginalMethods(): void
    {
        // SimpleClass::getValue() returns 42; mock must not call original
        $mock = mockof(new SimpleClass());
        $this->assertNotEquals(42, $mock->getValue());
    }

    public function testMockofAllowsConfiguringReturnValues(): void
    {
        $mock = mockof(new SimpleClass());
        $mock->method('getValue')->willReturn(99);
        $this->assertSame(99, $mock->getValue());
    }
}

<?php

declare(strict_types=1);

namespace Tests;

use Ariverrun\Mokket\Attribute\Mocked;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Tests\Dependency\SimpleInterface;
use function Ariverrun\Mokket\Util\mockof;

#[AllowMockObjectsWithoutExpectations]
final class MockedAttributeTest extends TestCase
{
    #[Mocked]
    private SimpleInterface $dep;

    #[Mocked]
    private SimpleInterface $secondDep;

    private SimpleInterface $unmockedDep;

    #[Mocked]
    private string $mockedBuiltinType;

    private static ?object $storedMock = null;

    public function testMockedPropertyIsInitialized(): void
    {
        $this->assertTrue(isset($this->dep));
    }

    public function testMockedPropertyIsMockObject(): void
    {
        $this->assertInstanceOf(MockObject::class, $this->dep);
    }

    public function testMockedPropertyImplementsExpectedInterface(): void
    {
        $this->assertInstanceOf(SimpleInterface::class, $this->dep);
    }

    public function testMultipleMockedPropertiesAreAllInitialized(): void
    {
        $this->assertTrue(isset($this->dep));
        $this->assertTrue(isset($this->secondDep));
    }

    public function testMultipleMockedPropertiesAreDistinctInstances(): void
    {
        $this->assertNotSame($this->dep, $this->secondDep);
    }

    public function testPropertyWithoutMockedAttributeIsNotAutoInitialized(): void
    {
        $this->assertFalse(isset($this->unmockedDep));
    }

    public function testMockedBuiltinTypePropertyIsSkipped(): void
    {
        $this->assertFalse(isset($this->mockedBuiltinType));
    }

    public function testMockedPropertyCanBeConfiguredViaMockof(): void
    {
        mockof($this->dep)
            ->method('returningStringMethodNoParams')
            ->willReturn('expected');

        $this->assertSame('expected', $this->dep->returningStringMethodNoParams());
    }

    public function testMockIsCreatedFreshForEachTest_store(): void
    {
        self::$storedMock = $this->dep;
        $this->assertInstanceOf(MockObject::class, self::$storedMock);
    }

    #[Depends('testMockIsCreatedFreshForEachTest_store')]
    public function testMockIsCreatedFreshForEachTest_verify(): void
    {
        $this->assertNotSame(self::$storedMock, $this->dep);
    }
}

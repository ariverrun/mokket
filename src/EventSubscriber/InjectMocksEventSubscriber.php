<?php

declare(strict_types=1);

namespace Ariverrun\Mokket\EventSubscriber;

use Ariverrun\Mokket\Attribute\Mocked;
use Ariverrun\Mokket\Exception\TestInstanceNotFoundException;
use PHPUnit\Event\Code\TestMethod;
use PHPUnit\Event\Test\Prepared;
use PHPUnit\Event\Test\PreparedSubscriber;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

final class InjectMocksEventSubscriber implements PreparedSubscriber
{
    private ReflectionClass $testClassReflector;

    public function notify(Prepared $event): void
    {
        $test = $event->test();

        if (!$test instanceof TestMethod) {
            return;
        }

        $testInstance = null;

        foreach (debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT) as $frame) {
            if (isset($frame['object']) && $frame['object'] instanceof TestCase) {
                $testInstance = $frame['object'];
                break;
            }
        }

        if (null === $testInstance) {
            throw new TestInstanceNotFoundException(
                sprintf('Test instance for %s test is not found in backtrace', $test->id())
            );
        }

        if (!isset($this->testClassReflector) || $this->testClassReflector->getName() !== $test->className()) {
            $this->testClassReflector  = new ReflectionClass($test->className());
        }
       
        foreach ($this->testClassReflector->getProperties() as $property) {
            $attributes = $property->getAttributes(Mocked::class);
            
            if (count($attributes) > 0) {               
                $type = $property->getType();

                if (null === $type) {
                    continue;
                }

                if ($type->isBuiltin()) {
                    continue;
                }

                $typeName = $type->getName();

                $method = new ReflectionMethod($testInstance, 'createMock');
                $mock = $method->invoke($testInstance, $typeName);
                $property->setValue($testInstance, $mock);
            }
        }
    }
}
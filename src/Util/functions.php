<?php

declare(strict_types=1);

namespace Ariverrun\Mokket\Util;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Generator\Generator as MockGenerator;

function mockof(object $object): MockObject
{
    if ($object instanceof MockObject) {
        return $object;
    }

    return (new MockGenerator)->testDouble(
        $object::class,
        true,
        callOriginalConstructor: false,
        callOriginalClone: false,
        returnValueGeneration: true,
    );
}
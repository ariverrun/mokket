<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class SecondTest extends TestCase
{
    // #[Mocked]
    // private LoggerInterface $logger;
    
    public function testSomething(): void
    {
        // var_dump(__METHOD__);
        $this->assertTrue(true);
    }
}
<?php

declare(strict_types=1);

namespace Tests\Dependency;

interface SimpleInterface
{
    public function voidMethodNoParams(): void;
    public function returningStringMethodNoParams(): string;
}
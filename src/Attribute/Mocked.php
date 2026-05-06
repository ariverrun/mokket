<?php

declare(strict_types=1);

namespace Ariverrun\Mokket\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Mocked
{
}
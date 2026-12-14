<?php
declare(strict_types=1);

namespace Data\Semigroup;

function concatString(string $x, string $y): string
{
    return $x . $y;
}

function concatArray(array $x, array $y): array
{
    return \array_merge($x, $y);
}

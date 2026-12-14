<?php
declare(strict_types=1);

namespace Data\Ring;

function intSub(int $a, int $b): int
{
    return ((($a & 0xffffffff) - ($b & 0xffffffff)) << 32) >> 32;
}

function numSub(float $a, float $b): float
{
    return $a - $b;
}

<?php
declare(strict_types=1);

namespace Data\EuclideanRing;

function intDegree(int $x): int
{
    $x = ($x << 32) >> 32;
    $abs = $x < 0 ? -$x : $x;
    return $abs > 2147483647 ? 2147483647 : $abs;
}

function intDiv(int $x, int $y): int
{
    $x = ($x << 32) >> 32;
    $y = ($y << 32) >> 32;
    if ($y === 0) {
        return 0;
    }
    $q = \intdiv($x, $y);
    if ($x % $y < 0) {
        $q += $y > 0 ? -1 : 1;
    }
    return ($q << 32) >> 32;
}

function intMod(int $x, int $y): int
{
    $x = ($x << 32) >> 32;
    $y = ($y << 32) >> 32;
    if ($y === 0) {
        return 0;
    }
    $yy = $y < 0 ? -$y : $y;
    return (($x % $yy) + $yy) % $yy;
}

function numDiv(float $x, float $y): float
{
    return \fdiv($x, $y);
}

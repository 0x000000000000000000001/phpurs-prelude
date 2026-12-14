<?php
declare(strict_types=1);

namespace Data\HeytingAlgebra;

function boolConj(bool $a, bool $b): bool
{
    return $a && $b;
}

function boolDisj(bool $a, bool $b): bool
{
    return $a || $b;
}

function boolNot(bool $a): bool
{
    return !$a;
}

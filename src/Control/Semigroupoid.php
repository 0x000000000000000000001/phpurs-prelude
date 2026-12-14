<?php
declare(strict_types=1);

namespace Control\Semigroupoid;

function composeImpl(callable $f, callable $g, mixed $a): mixed
{
    return $f($g($a));
}

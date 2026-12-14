<?php
declare(strict_types=1);

namespace Control\Extend;

function arrayExtend(callable $f, array $xs): array
{
    $r = [];
    $len = \count($xs);
    for ($i = 0; $i < $len; $i++) {
        $r[] = $f(\array_slice($xs, $i));
    }
    return $r;
}

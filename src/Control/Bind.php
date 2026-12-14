<?php
declare(strict_types=1);

namespace Control\Bind;

function arrayBind(array $xs, callable $f): array
{
    $r = [];
    foreach ($xs as $x) {
        foreach ($f($x) as $y) {
            $r[] = $y;
        }
    }
    return $r;
}

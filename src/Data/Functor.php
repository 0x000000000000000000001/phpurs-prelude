<?php
declare(strict_types=1);

namespace Data\Functor;

function arrayMap(callable $f, array $arr): array
{
    $res = [];
    foreach ($arr as $x) {
        $res[] = $f($x);
    }
    return $res;
}

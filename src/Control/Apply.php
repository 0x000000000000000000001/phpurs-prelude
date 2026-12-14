<?php
declare(strict_types=1);

namespace Control\Apply;

function arrayApply(array $fs, array $xs): array
{
    $r = [];
    foreach ($fs as $f) {
        foreach ($xs as $x) {
            $r[] = $f($x);
        }
    }
    return $r;
}

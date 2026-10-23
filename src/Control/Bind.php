<?php

$arrayBind = function ($xs, $f) {
    $r = [];
    foreach ($xs as $x) {
        foreach ($f($x) as $y) {
            $r[] = $y;
        }
    }
    return $r;
};

$exports['arrayBind'] = $arrayBind;
return $exports;

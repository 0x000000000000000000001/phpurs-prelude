<?php

$arrayMap = function ($f, $arr) {
    $res = [];
    foreach ($arr as $x) {
        $res[] = $f($x);
    }
    return $res;
};

$exports['arrayMap'] = $arrayMap;
return $exports;

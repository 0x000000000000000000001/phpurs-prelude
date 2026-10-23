<?php

$concatString = function ($x, $y) {
    return $x . $y;
};
$concatArray = function ($x, $y) {
    return \array_merge($x, $y);
};

$exports['concatString'] = $concatString;
$exports['concatArray'] = $concatArray;
return $exports;

<?php

$intAdd = function ($a, $b) {
    return $a + $b;
};
$intMul = function ($a, $b) {
    return ((int) ((float) (($a << 32) >> 32) * (float) (($b << 32) >> 32)) << 32) >> 32;
};
$numAdd = function ($a, $b) {
    return (float) ($a + $b);
};
$numMul = function ($a, $b) {
    return (float) ($a * $b);
};

$exports['intAdd'] = $intAdd;
$exports['intMul'] = $intMul;
$exports['numAdd'] = $numAdd;
$exports['numMul'] = $numMul;
return $exports;

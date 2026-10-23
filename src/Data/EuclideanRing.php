<?php

$intDegree = function ($x) {
    return abs($x);
};
$intDiv = function ($x, $y) {
    return (int) ($x / $y);
};
$intMod = function ($x, $y) {
    return $x % $y;
};
$numDiv = function ($x, $y) {
    return $x / $y;
};

$exports['intDegree'] = $intDegree;
$exports['intDiv'] = $intDiv;
$exports['intMod'] = $intMod;
$exports['numDiv'] = $numDiv;
return $exports;

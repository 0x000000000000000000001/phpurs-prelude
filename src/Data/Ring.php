<?php

$intSub = function ($a, $b) {
    return $a - $b;
};
$numSub = function ($a, $b) {
    return (float) ($a - $b);
};

$exports['intSub'] = $intSub;
$exports['numSub'] = $numSub;
return $exports;

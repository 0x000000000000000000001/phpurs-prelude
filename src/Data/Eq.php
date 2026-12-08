<?php

$eqIntImpl = function ($a, $b) {
    return $a === $b;
};
$eqStringImpl = $eqIntImpl;
$eqNumberImpl = function ($a, $b) {
    return (float) $a === (float) $b;
};
$eqCharImpl = $eqIntImpl;
$eqBooleanImpl = $eqIntImpl;

$eqArrayImpl = function ($f, $xs, $ys) {
    $n = \count($xs);
    if ($n !== \count($ys)) {
        return false;
    }
    if (
        $f === ($GLOBALS['Data_Eq_eqIntImpl'] ?? null)
        || $f === ($GLOBALS['Data_Eq_eqStringImpl'] ?? null)
        || $f === ($GLOBALS['Data_Eq_eqCharImpl'] ?? null)
        || $f === ($GLOBALS['Data_Eq_eqBooleanImpl'] ?? null)
    ) {
        return $xs === $ys;
    }
    for ($i = 0; $i < $n; $i++) {
        if (!$f($xs[$i], $ys[$i])) {
            return false;
        }
    }
    return true;
};

$exports['eqIntImpl'] = $eqIntImpl;
$exports['eqStringImpl'] = $eqStringImpl;
$exports['eqNumberImpl'] = $eqNumberImpl;
$exports['eqCharImpl'] = $eqCharImpl;
$exports['eqBooleanImpl'] = $eqBooleanImpl;
$exports['eqArrayImpl'] = $eqArrayImpl;
return $exports;

<?php

$showIntImpl = function ($i) {
    return (string) $i;
};
$showStringImpl = function ($s) {
    return json_encode($s);
};
$showNumberImpl = function ($n) {
    $str = (string) $n;
    if (
        strpos($str, '.') === false &&
        strpos($str, 'e') === false &&
        strpos($str, 'E') === false &&
        !is_nan($n)
    ) {
        return $str . '.0';
    }
    return $str;
};
$showCharImpl = function ($c) {
    return "'" . $c . "'";
};
$showArrayImpl = function ($f, $xs) {
    return '[' . implode(',', array_map($f, $xs)) . ']';
};

$exports['showIntImpl'] = $showIntImpl;
$exports['showStringImpl'] = $showStringImpl;
$exports['showNumberImpl'] = $showNumberImpl;
$exports['showCharImpl'] = $showCharImpl;
$exports['showArrayImpl'] = $showArrayImpl;
return $exports;

<?php

$exports = [];

$_composeImpl = function ($f, $g, $a) {
    return $f($g($a));
};

$exports['composeImpl'] = $_composeImpl;
return $exports;

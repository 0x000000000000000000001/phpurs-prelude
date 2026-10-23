<?php

$arrayMap = function ($f, $arr) {
    return array_map($f, $arr);
};

$exports['arrayMap'] = $arrayMap;
return $exports;

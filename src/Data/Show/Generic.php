<?php

$intercalate = function ($separator, $xs) {
    return implode($separator, $xs);
};

$exports['intercalate'] = $intercalate;
return $exports;

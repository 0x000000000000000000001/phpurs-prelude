<?php
declare(strict_types=1);

namespace Data\Show;

function showIntImpl(int $i): string
{
    return (string) $i;
}

function showStringImpl(string $s): string
{
    $encoded = \json_encode($s);
    return $encoded === false ? '""' : $encoded;
}

function showNumberImpl(float $n): string
{
    if (\is_nan($n)) {
        return 'NaN';
    }
    if (\is_infinite($n)) {
        return $n > 0 ? 'Infinity' : '-Infinity';
    }
    $str = (string) $n;
    if (
        \strpos($str, '.') === false &&
        \strpos($str, 'e') === false &&
        \strpos($str, 'E') === false
    ) {
        return $str . '.0';
    }
    return $str;
}

function showCharImpl(string $c): string
{
    return "'" . $c . "'";
}

function showArrayImpl(callable $f, array $xs): string
{
    $parts = [];
    foreach ($xs as $x) {
        $parts[] = $f($x);
    }
    return '[' . \implode(',', $parts) . ']';
}

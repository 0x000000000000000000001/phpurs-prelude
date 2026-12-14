<?php
declare(strict_types=1);

namespace Record\Unsafe;

function unsafeHas(string $label, object|array $rec): bool
{
    return \is_array($rec)
        ? \array_key_exists($label, $rec)
        : \property_exists($rec, $label);
}

function unsafeGet(string $label, object|array $rec): mixed
{
    return \is_array($rec) ? ($rec[$label] ?? null) : ($rec->{$label} ?? null);
}

function unsafeSet(string $label, mixed $value, object|array $rec): object|array
{
    if (\is_array($rec)) {
        $copy = $rec;
        $copy[$label] = $value;
        return $copy;
    }
    $copy = clone $rec;
    $copy->{$label} = $value;
    return $copy;
}

function unsafeDelete(string $label, object|array $rec): object|array
{
    if (\is_array($rec)) {
        $copy = $rec;
        unset($copy[$label]);
        return $copy;
    }
    $copy = clone $rec;
    unset($copy->{$label});
    return $copy;
}

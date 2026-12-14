<?php
declare(strict_types=1);

namespace Test\Main;

function testNumberShow(callable $showNumber, mixed $_unit): int
{
    $cases = [
        [0.0, '0.0'],
        [1.0, '1.0'],
        [-1.0, '-1.0'],
        [500.0, '500.0'],
        [1e10, '10000000000.0'],
        [1e10 + 0.5, '10000000000.5'],
        [-1e10, '-10000000000.0'],
        [-1e10 - 0.5, '-10000000000.5'],
        [1e21, '1e+21'],
        [1e-21, '1e-21'],
        [1.5e21, '1.5e+21'],
        [1.5e-10, '1.5e-10'],
        [\NAN, 'NaN'],
        [\INF, 'Infinity'],
        [-\INF, '-Infinity'],
    ];

    foreach ($cases as [$input, $expected]) {
        $actual = $showNumber($input);
        if ($expected !== $actual) {
            throw new \Exception(
                'For ' . $input . ', expected ' . $expected . ', got: ' . $actual . '.'
            );
        }
    }

    return 1;
}

function makeArray(int $length): array
{
    $arr = [];
    for ($i = 0; $i < $length; $i++) {
        $arr[] = $i;
    }
    return $arr;
}

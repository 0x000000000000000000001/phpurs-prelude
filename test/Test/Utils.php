<?php
declare(strict_types=1);

namespace Test\Utils;

function throwErr(string $msg, mixed $_unit): never
{
    throw new \Exception($msg);
}

<?php
declare(strict_types=1);

namespace Data\Show\Generic;

function intercalate(string $separator, array $xs): string
{
    return \implode($separator, $xs);
}

<?php

declare(strict_types=1);

use A\Dumper\Dumper;

if (!function_exists('dump'))
{
    function dump(mixed ...$values) : void
    {
        Dumper::dump(...$values);
    }
}

<?php

declare(strict_types=1);

use A\Dumper\Dumper;

if (!function_exists('dd'))
{
    function dd(mixed ...$values) : never
    {
        Dumper::dump(...$values);
        exit(0);
    }
}

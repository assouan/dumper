<?php

declare(strict_types=1);

namespace A\Dumper;

use A\Dumper\Renderer\AnsiRenderer;
use A\Dumper\Renderer\HtmlRenderer;
use A\Dumper\Renderer\RendererInterface;
use A\Dumper\Renderer\TextRendererInterface;

class Dumper
{
    protected const MAX_DEPTH = 8;
    protected const MAX_ITEMS = 256;
    protected const MAX_STRING_LENGTH = 1024;

    public static function dump(mixed ...$values) : void
    {
        foreach ($values as $value)
        {
            static::dump_value($value);
        }
    }

    protected static function dump_value(mixed $value, int $depth = 0, int &$counter = 0) : void
    {
        static $renderer = PHP_SAPI === 'cli' ? new AnsiRenderer() : new HtmlRenderer();

        $depth++;
        $counter++;

        switch ($value |> gettype(...) |> strtolower(...))
        {
            // Scalar
            case 'null'   : $renderer->render_null(); break;
            case 'boolean': $renderer->render_boolean($value); break;
            case 'integer': $renderer->render_integer($value); break;
            case 'float'  : $renderer->render_float($value); break;
            case 'string' : $renderer->render_string(substr($value, 0, self::MAX_STRING_LENGTH)); break;
            // Array
            case 'array':
                $renderer->render_array($value);
                foreach ($value as $k => $v)
                {
                    if ($depth >= self::MAX_DEPTH OR $counter >= self::MAX_ITEMS)
                    {
                        echo '...';
                        break;
                    }
                    $renderer->render_array_key($k);
                    static::dump_value($v, $depth, $counter);
                }
                $renderer->render_array_end();
                break;
            // Object
            case 'object':
                $renderer->render_object($value);
                foreach ((array)$value as $k => $v)
                {
                    if ($depth >= self::MAX_DEPTH OR $counter >= self::MAX_ITEMS)
                    {
                        echo '...';
                        break;
                    }
                    $renderer->render_object_property($k);
                    static::dump_value($v, $depth, $counter);
                }
                $renderer->render_object_end();
                break;
            // Others
            case 'resource' : $renderer->render_resource($value); break;
            default: $renderer->render($value); break;
        }
    }
}

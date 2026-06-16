<?php

declare(strict_types=1);

namespace A\Dumper;

use A\Dumper\Renderer\AnsiRenderer;
use A\Dumper\Renderer\HtmlRenderer;
use A\Dumper\Renderer\RendererInterface;

class Dumper
{
    protected const MAX_DEPTH = 8;
    protected const MAX_ITEMS = 256;
    protected const MAX_STRING_LENGTH = 1024;

    public static function dump(mixed ...$values) : void
    {
        $renderer = PHP_SAPI === 'cli' ? AnsiRenderer::class : HtmlRenderer::class;
        $objects = [];

        $renderer::render_start();

        foreach ($values as $index => $value)
        {
            if ($index > 0)
            {
                $renderer::render_separator();
            }

            static::dump_value($renderer, $value, null, '', true, 0, $objects);
        }

        $renderer::render_end();
    }

    /**
     * @param class-string<RendererInterface> $renderer
     * @param array<int, true> $objects
     */
    protected static function dump_value(string $renderer, mixed $value, ?string $label, string $prefix, bool $is_last, int $depth, array &$objects) : void
    {
        if ($depth >= self::MAX_DEPTH)
        {
            $renderer::render_limit($label, $prefix, $is_last, 'max depth');
            return;
        }

        switch (gettype($value))
        {
            case 'NULL':
                $renderer::render_null($label, $prefix, $is_last);
                break;

            case 'boolean':
                $renderer::render_boolean($value, $label, $prefix, $is_last);
                break;

            case 'integer':
                $renderer::render_integer($value, $label, $prefix, $is_last);
                break;

            case 'double':
                $renderer::render_float($value, $label, $prefix, $is_last);
                break;

            case 'string':
                $renderer::render_string(
                    static::short_string($value),
                    strlen($value),
                    strlen($value) > self::MAX_STRING_LENGTH,
                    $label,
                    $prefix,
                    $is_last,
                );
                break;

            case 'array':
                static::dump_array($renderer, $value, $label, $prefix, $is_last, $depth, $objects);
                break;

            case 'object':
                static::dump_object($renderer, $value, $label, $prefix, $is_last, $depth, $objects);
                break;

            case 'resource':
                $renderer::render_resource($value, $label, $prefix, $is_last);
                break;

            case 'resource (closed)':
                $renderer::render_closed_resource($label, $prefix, $is_last);
                break;

            default:
                $renderer::render_unknown($value, $label, $prefix, $is_last);
                break;
        }
    }

    /**
     * @param class-string<RendererInterface> $renderer
     * @param array<int, true> $objects
     */
    protected static function dump_array(string $renderer, array $value, ?string $label, string $prefix, bool $is_last, int $depth, array &$objects) : void
    {
        $renderer::render_array($value, $label, $prefix, $is_last);

        $count = count($value);
        $index = 0;
        $child_prefix = $label === null ? '' : $renderer::child_prefix($prefix, $is_last);

        foreach ($value as $key => $item)
        {
            if ($index >= self::MAX_ITEMS)
            {
                $renderer::render_limit(null, $child_prefix, true, 'max items');
                break;
            }

            $child_is_last = $index === $count - 1 OR $index === self::MAX_ITEMS - 1;

            if ($count > self::MAX_ITEMS AND $index === self::MAX_ITEMS - 1)
            {
                $child_is_last = false;
            }

            static::dump_value($renderer, $item, (string)$key, $child_prefix, $child_is_last, $depth + 1, $objects);
            $index++;
        }
    }

    /**
     * @param class-string<RendererInterface> $renderer
     * @param array<int, true> $objects
     */
    protected static function dump_object(string $renderer, object $value, ?string $label, string $prefix, bool $is_last, int $depth, array &$objects) : void
    {
        $id = spl_object_id($value);

        if (isset($objects[$id]))
        {
            $renderer::render_recursion($label, $prefix, $is_last);
            return;
        }

        $properties = static::object_properties($value);
        $renderer::render_object($value, $label, $prefix, $is_last);

        $objects[$id] = true;
        $count = count($properties);
        $index = 0;
        $child_prefix = $label === null ? '' : $renderer::child_prefix($prefix, $is_last);

        foreach ($properties as $name => $property_value)
        {
            if ($index >= self::MAX_ITEMS)
            {
                $renderer::render_limit(null, $child_prefix, true, 'max items');
                break;
            }

            $child_is_last = $index === $count - 1 OR $index === self::MAX_ITEMS - 1;

            if ($property_value instanceof \ReflectionProperty)
            {
                if (!$property_value->isInitialized($value))
                {
                    $renderer::render_uninitialized($name, $child_prefix, $child_is_last);
                }
                else
                {
                    static::dump_value($renderer, $property_value->getValue($value), $name, $child_prefix, $child_is_last, $depth + 1, $objects);
                }
            }
            else
            {
                static::dump_value($renderer, $property_value, $name, $child_prefix, $child_is_last, $depth + 1, $objects);
            }

            $index++;
        }

        unset($objects[$id]);
    }

    /**
     * @return array<string, mixed|\ReflectionProperty>
     */
    protected static function object_properties(object $value) : array
    {
        $reflection = new \ReflectionObject($value);
        $properties = [];

        foreach ($reflection->getProperties() as $property)
        {
            if (!$property->isStatic())
            {
                $properties[static::property_name($property)] = $property;
            }
        }

        if ($properties !== [])
        {
            return $properties;
        }

        foreach ((array)$value as $name => $property_value)
        {
            $properties[static::debug_property_name($name)] = $property_value;
        }

        return $properties;
    }

    protected static function property_name(\ReflectionProperty $property) : string
    {
        if ($property->isPublic())
        {
            return '$' . $property->getName();
        }

        if ($property->isProtected())
        {
            return 'protected $' . $property->getName();
        }

        return 'private ' . $property->getDeclaringClass()->getShortName() . '::$' . $property->getName();
    }

    protected static function debug_property_name(int|string $name) : string
    {
        $name = (string)$name;

        if (str_starts_with($name, "\0*\0"))
        {
            return 'protected $' . substr($name, 3);
        }

        if (str_starts_with($name, "\0"))
        {
            $parts = explode("\0", $name);

            if (count($parts) >= 3)
            {
                return 'private ' . $parts[1] . '::$' . $parts[2];
            }
        }

        return $name;
    }

    protected static function short_string(string $value) : string
    {
        return addcslashes(substr($value, 0, self::MAX_STRING_LENGTH), "\0..\37\\\"");
    }
}

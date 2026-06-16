<?php

declare(strict_types=1);

namespace A\Dumper;

use A\Dumper\Renderer\AnsiRenderer;
use A\Dumper\Renderer\HtmlRenderer;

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

    protected static function dump_value(string $renderer, mixed $value, ?string $label, string $prefix, bool $is_last, int $depth, array &$objects) : void
    {
        if ($depth >= self::MAX_DEPTH)
        {
            $renderer::render_line($label, $prefix, $is_last, $renderer::render_comment('... max depth'));
            return;
        }

        if (is_array($value))
        {
            $renderer::render_line($label, $prefix, $is_last, $renderer::render_type('array') . $renderer::render_comment(' (size=' . count($value) . ')'));
            static::dump_children($renderer, $value, $label, $prefix, $is_last, $depth, $objects);
            return;
        }

        if (is_object($value))
        {
            $id = spl_object_id($value);

            if (isset($objects[$id]))
            {
                $renderer::render_line($label, $prefix, $is_last, $renderer::render_comment('*RECURSION*'));
                return;
            }

            $renderer::render_line($label, $prefix, $is_last, $renderer::render_type('object') . $renderer::render_comment(' (' . $value::class . ')'));
            $objects[$id] = true;
            static::dump_children($renderer, static::object_properties($value), $label, $prefix, $is_last, $depth, $objects, $value);
            unset($objects[$id]);
            return;
        }

        $renderer::render_line($label, $prefix, $is_last, match (gettype($value))
        {
            'NULL' => $renderer::render_keyword('null'),
            'boolean' => $renderer::render_keyword($value ? 'true' : 'false'),
            'integer' => $renderer::render_number((string)$value),
            'double' => $renderer::render_number(match (true)
            {
                is_nan($value) => 'NAN',
                $value === INF => 'INF',
                $value === -INF => '-INF',
                default => (string)$value,
            }),
            'string' => static::render_string($renderer, $value),
            'resource' => $renderer::render_comment('resource (' . get_resource_type($value) . ')'),
            'resource (closed)' => $renderer::render_comment('resource (closed)'),
            default => $renderer::render_comment(get_debug_type($value)),
        });
    }

    protected static function dump_children(string $renderer, array $children, ?string $label, string $prefix, bool $is_last, int $depth, array &$objects, ?object $object = null) : void
    {
        $count = count($children);
        $prefix = $renderer::child_prefix($label, $prefix, $is_last);
        $shown = min($count, self::MAX_ITEMS);
        $index = 0;

        foreach (array_slice($children, 0, self::MAX_ITEMS, true) as $name => $child)
        {
            $last = ++$index === $shown && $count <= self::MAX_ITEMS;

            if ($child instanceof \ReflectionProperty)
            {
                if (!$child->isInitialized($object))
                {
                    $renderer::render_line((string)$name, $prefix, $last, $renderer::render_comment('uninitialized'));
                    continue;
                }

                $child = $child->getValue($object);
            }

            static::dump_value($renderer, $child, (string)$name, $prefix, $last, $depth + 1, $objects);
        }

        if ($count > self::MAX_ITEMS)
        {
            $renderer::render_line('', $prefix, true, $renderer::render_comment('... max items'));
        }
    }

    protected static function object_properties(object $value) : array
    {
        $properties = [];

        foreach ((new \ReflectionObject($value))->getProperties() as $property)
        {
            if (!$property->isStatic())
            {
                $properties['$' . $property->getName()] = $property;
            }
        }

        return $properties ?: (array)$value;
    }

    protected static function render_string(string $renderer, string $value) : string
    {
        $length = strlen($value);
        $value = addcslashes(substr($value, 0, self::MAX_STRING_LENGTH), "\0..\37\\\"");

        return $renderer::render_string('"' . $value . ($length > self::MAX_STRING_LENGTH ? '...' : '') . '"')
            . ' ' . $renderer::render_comment('(length=' . $length . ')');
    }
}

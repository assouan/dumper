<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

class AnsiRenderer implements RendererInterface
{
    public static function render_start() : void
    {
    }

    public static function render_separator() : void
    {
        echo PHP_EOL;
    }

    public static function render_end() : void
    {
    }

    public static function child_prefix(string $prefix, bool $is_last) : string
    {
        return $prefix . ($is_last ? '   ' : "\u{2502}  ");
    }

    public static function render_keyword(string $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color($value, '36;1'));
    }

    public static function render_null(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_keyword('null', $label, $prefix, $is_last);
    }

    public static function render_boolean(bool $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_keyword($value ? 'true' : 'false', $label, $prefix, $is_last);
    }

    public static function render_integer(int $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color((string)$value, '36'));
    }

    public static function render_float(float $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color(static::float($value), '36'));
    }

    public static function render_string(string $value, int $length, bool $truncated, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line(
            $label,
            $prefix,
            $is_last,
            static::color('"' . $value . ($truncated ? '...' : '') . '"', '32') . ' ' . static::color('(length=' . $length . ')', '90'),
        );
    }

    public static function render_array(array $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('array', '35') . static::color(' (size=' . count($value) . ')', '90'));
    }

    public static function render_object(object $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('object', '35') . static::color(' (' . $value::class . ')', '90'));
    }

    public static function render_resource(mixed $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('resource (' . get_resource_type($value) . ')', '90'));
    }

    public static function render_closed_resource(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('resource (closed)', '90'));
    }

    public static function render_recursion(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('*RECURSION*', '90'));
    }

    public static function render_uninitialized(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('uninitialized', '90'));
    }

    public static function render_limit(?string $label, string $prefix, bool $is_last, string $limit) : void
    {
        static::render_line($label, $prefix, $is_last, static::color('... ' . $limit, '90'));
    }

    public static function render_unknown(mixed $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::color(get_debug_type($value), '90'));
    }

    protected static function render_line(?string $label, string $prefix, bool $is_last, string $value) : void
    {
        if ($label !== null)
        {
            echo $prefix . ($is_last ? "\u{2514}\u{2500} " : "\u{251C}\u{2500} ") . static::color($label, '33') . ': ';
        }

        echo $value . PHP_EOL;
    }

    protected static function float(float $value) : string
    {
        if (is_nan($value))
        {
            return 'NAN';
        }

        if ($value === INF)
        {
            return 'INF';
        }

        if ($value === -INF)
        {
            return '-INF';
        }

        return (string)$value;
    }

    protected static function color(string $value, string $code) : string
    {
        return "\033[{$code}m{$value}\033[0m";
    }
}

<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

class HtmlRenderer implements RendererInterface
{
    public static function render_start() : void
    {
        echo '<pre style="background:#111827;color:#e5e7eb;font:13px/1.45 Consolas,Monaco,monospace;margin:12px 0;padding:12px;border-radius:6px;overflow:auto">';
    }

    public static function render_separator() : void
    {
        echo PHP_EOL;
    }

    public static function render_end() : void
    {
        echo '</pre>';
    }

    public static function child_prefix(string $prefix, bool $is_last) : string
    {
        return $prefix . ($is_last ? '   ' : "\u{2502}  ");
    }

    public static function render_keyword(string $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span($value, '#38bdf8'));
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
        static::render_line($label, $prefix, $is_last, static::span((string)$value, '#38bdf8'));
    }

    public static function render_float(float $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span(static::float($value), '#38bdf8'));
    }

    public static function render_string(string $value, int $length, bool $truncated, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line(
            $label,
            $prefix,
            $is_last,
            static::span('"' . $value . ($truncated ? '...' : '') . '"', '#4ade80') . ' ' . static::span('(length=' . $length . ')', '#9ca3af'),
        );
    }

    public static function render_array(array $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('array', '#c084fc') . static::span(' (size=' . count($value) . ')', '#9ca3af'));
    }

    public static function render_object(object $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('object', '#c084fc') . static::span(' (' . $value::class . ')', '#9ca3af'));
    }

    public static function render_resource(mixed $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('resource (' . get_resource_type($value) . ')', '#9ca3af'));
    }

    public static function render_closed_resource(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('resource (closed)', '#9ca3af'));
    }

    public static function render_recursion(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('*RECURSION*', '#9ca3af'));
    }

    public static function render_uninitialized(?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('uninitialized', '#9ca3af'));
    }

    public static function render_limit(?string $label, string $prefix, bool $is_last, string $limit) : void
    {
        static::render_line($label, $prefix, $is_last, static::span('... ' . $limit, '#9ca3af'));
    }

    public static function render_unknown(mixed $value, ?string $label, string $prefix, bool $is_last) : void
    {
        static::render_line($label, $prefix, $is_last, static::span(get_debug_type($value), '#9ca3af'));
    }

    protected static function render_line(?string $label, string $prefix, bool $is_last, string $value) : void
    {
        if ($label !== null)
        {
            echo static::escape($prefix . ($is_last ? "\u{2514}\u{2500} " : "\u{251C}\u{2500} ")) . static::span($label, '#fbbf24') . ': ';
        }

        echo $value . PHP_EOL;
    }

    protected static function span(string $value, string $color) : string
    {
        return '<span style="color:' . $color . '">' . static::escape($value) . '</span>';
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

    protected static function escape(string $value) : string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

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

    public static function render_line(?string $label, string $prefix, bool $is_last, string $value) : void
    {
        if ($label !== null)
        {
            echo static::escape($prefix . ($is_last ? "\u{2514}\u{2500} " : "\u{251C}\u{2500} "));

            if ($label !== '')
            {
                echo static::span($label, '#fbbf24') . ': ';
            }
        }

        echo $value . PHP_EOL;
    }

    public static function child_prefix(?string $label, string $prefix, bool $is_last) : string
    {
        return $label === null ? '' : $prefix . ($is_last ? '   ' : "\u{2502}  ");
    }

    public static function render_keyword(string $value) : string
    {
        return static::span($value, '#38bdf8');
    }

    public static function render_number(string $value) : string
    {
        return static::span($value, '#38bdf8');
    }

    public static function render_string(string $value) : string
    {
        return static::span($value, '#4ade80');
    }

    public static function render_type(string $value) : string
    {
        return static::span($value, '#c084fc');
    }

    public static function render_comment(string $value) : string
    {
        return static::span($value, '#9ca3af');
    }

    protected static function span(string $value, string $color) : string
    {
        return '<span style="color:' . $color . '">' . static::escape($value) . '</span>';
    }

    protected static function escape(string $value) : string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

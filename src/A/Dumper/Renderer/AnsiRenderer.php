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

    public static function render_line(?string $label, string $prefix, bool $is_last, string $value) : void
    {
        if ($label !== null)
        {
            echo $prefix . ($is_last ? "\u{2514}\u{2500} " : "\u{251C}\u{2500} ");

            if ($label !== '')
            {
                echo static::color($label, '33') . ': ';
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
        return static::color($value, '36;1');
    }

    public static function render_number(string $value) : string
    {
        return static::color($value, '36');
    }

    public static function render_string(string $value) : string
    {
        return static::color($value, '32');
    }

    public static function render_type(string $value) : string
    {
        return static::color($value, '35');
    }

    public static function render_comment(string $value) : string
    {
        return static::color($value, '90');
    }

    protected static function color(string $value, string $code) : string
    {
        return "\033[{$code}m{$value}\033[0m";
    }
}

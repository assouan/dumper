<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

class AnsiRenderer extends TextRendererInterface
{
    public static function render_keyword(string $value) : void
    {
        echo $value . PHP_EOL;
    }

    public static function render_null() : void
    {
        static::render_keyword('null');
    }

    public static function render_boolean(bool $value) : void
    {
        static::render_keyword($value ? 'true' : 'false');
    }






    protected function type(string $value) : string
    {
        return $this->color($value, '35');
    }

    protected function scalar(string $value) : string
    {
        return $this->color($value, '36');
    }

    protected function string_value(string $value) : string
    {
        return $this->color($value, '32');
    }

    protected function key(string $value) : string
    {
        return $this->color($value, '33');
    }

    protected function meta(string $value) : string
    {
        return $this->color($value, '90');
    }

    protected function color(string $value, string $code) : string
    {
        return "\033[{$code}m{$value}\033[0m";
    }
}

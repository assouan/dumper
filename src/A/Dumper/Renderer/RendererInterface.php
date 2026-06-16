<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

interface RendererInterface
{
    public static function render_start() : void;
    public static function render_separator() : void;
    public static function render_end() : void;
    public static function render_line(?string $label, string $prefix, bool $is_last, string $value) : void;
    public static function child_prefix(?string $label, string $prefix, bool $is_last) : string;
    public static function render_keyword(string $value) : string;
    public static function render_number(string $value) : string;
    public static function render_string(string $value) : string;
    public static function render_type(string $value) : string;
    public static function render_comment(string $value) : string;
}

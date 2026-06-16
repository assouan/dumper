<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

interface RendererInterface
{
    public static function render_start() : void;
    public static function render_separator() : void;
    public static function render_end() : void;
    public static function child_prefix(string $prefix, bool $is_last) : string;
    public static function render_keyword(string $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_null(?string $label, string $prefix, bool $is_last) : void;
    public static function render_boolean(bool $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_integer(int $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_float(float $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_string(string $value, int $length, bool $truncated, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_array(array $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_object(object $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_resource(mixed $value, ?string $label, string $prefix, bool $is_last) : void;
    public static function render_closed_resource(?string $label, string $prefix, bool $is_last) : void;
    public static function render_recursion(?string $label, string $prefix, bool $is_last) : void;
    public static function render_uninitialized(?string $label, string $prefix, bool $is_last) : void;
    public static function render_limit(?string $label, string $prefix, bool $is_last, string $limit) : void;
    public static function render_unknown(mixed $value, ?string $label, string $prefix, bool $is_last) : void;
}

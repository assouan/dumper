<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

interface RendererInterface
{
    public static function render_null() : void;
    public static function render_boolean(bool $value) : void;
    public static function render_integer(int $value) : void;
    public static function render_float(float $value) : void;
    public static function render_string(string $value) : void;
    public static function render_array(array $value) : void;
    public static function render_array_key(string $value) : void;
    public static function render_array_end() : void;
    public static function render_object(object $value) : void;
    public static function render_object_key(string $value) : void;
    public static function render_object_end() : void;
    public static function render_resource(string $value) : void;
}

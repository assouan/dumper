<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

interface RendererInterface
{
    public function common(string $value) : string;
    public function number(string $value) : string;
    public function xxxxx(string $value) : string;
    public function xxxxx(string $value) : string;
    public function xxxxx(string $value) : string;
    public function xxxxx(string $value) : string;
    public function xxxxx(string $value) : string;
    public function xxxxx(string $value) : string;
    public function xxxxx(string $value) : string;


    public function render(array $values, int $max_depth, int $max_items, int $max_string_length) : string;
}

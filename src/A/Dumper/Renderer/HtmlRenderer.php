<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

class HtmlRenderer extends TextRendererInterface
{
    public function render(array $values, int $max_depth, int $max_items, int $max_string_length) : string
    {
        $dump = parent::render($values, $max_depth, $max_items, $max_string_length);

        return '<pre style="background:#111827;color:#e5e7eb;font:13px/1.45 Consolas,Monaco,monospace;margin:12px 0;padding:12px;border-radius:6px;overflow:auto">'
            . $dump
            . '</pre>';
    }

    protected function type(string $value) : string
    {
        return $this->span($value, '#c084fc');
    }

    protected function scalar(string $value) : string
    {
        return $this->span($value, '#38bdf8');
    }

    protected function string_value(string $value) : string
    {
        return $this->span($value, '#4ade80');
    }

    protected function key(string $value) : string
    {
        return $this->span($value, '#fbbf24');
    }

    protected function meta(string $value) : string
    {
        return $this->span($value, '#9ca3af');
    }

    protected function span(string $value, string $color) : string
    {
        return '<span style="color:' . $color . '">' . htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';
    }
}

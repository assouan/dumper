<?php

declare(strict_types=1);

namespace A\Dumper\Renderer;

class TextRendererInterface implements RendererInterface
{






    protected const INDENT = '    ';

    public function render(array $values, int $max_depth, int $max_items, int $max_string_length) : string
    {
        $lines = [];
        $objects = new \SplObjectStorage();

        foreach ($values as $index => $value)
        {
            $label = count($values) > 1 ? '#' . ($index + 1) . ' ' : '';
            $lines[] = $label . $this->value($value, 0, $objects, $max_depth, $max_items, $max_string_length);
        }

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }

    protected function value(mixed $value, int $depth, \SplObjectStorage $objects, int $max_depth, int $max_items, int $max_string_length) : string
    {
        if ($depth >= $max_depth)
        {
            return $this->meta('...');
        }

        return match (gettype($value))
        {
            'NULL' => $this->meta('null'),
            'boolean' => $this->type('bool') . '(' . $this->scalar($value ? 'true' : 'false') . ')',
            'integer' => $this->type('int') . '(' . $this->scalar((string)$value) . ')',
            'double' => $this->type('float') . '(' . $this->scalar((string)$value) . ')',
            'string' => $this->string($value, $max_string_length),
            'array' => $this->array($value, $depth, $objects, $max_depth, $max_items, $max_string_length),
            'object' => $this->object($value, $depth, $objects, $max_depth, $max_items, $max_string_length),
            'resource' => $this->resource($value),
            'resource (closed)' => $this->meta('resource(closed)'),
            default => $this->meta(get_debug_type($value)),
        };
    }

    protected function string(string $value, int $max_string_length) : string
    {
        $display = $value;

        if (strlen($display) > $max_string_length)
        {
            $display = substr($display, 0, $max_string_length) . '...';
        }

        return $this->type('string') . '(' . strlen($value) . ') ' . $this->string_value('"' . $display . '"');
    }

    protected function array(array $value, int $depth, \SplObjectStorage $objects, int $max_depth, int $max_items, int $max_string_length) : string
    {
        if ($value === [])
        {
            return $this->type('array') . '(0) []';
        }

        $lines = [$this->type('array') . '(' . count($value) . ') ['];
        $count = 0;

        foreach ($value as $key => $item)
        {
            if ($count++ >= $max_items)
            {
                $lines[] = $this->indent($depth + 1) . $this->meta('...');
                break;
            }

            $lines[] = $this->indent($depth + 1)
                . $this->key((string)$key)
                . ' => '
                . $this->value($item, $depth + 1, $objects, $max_depth, $max_items, $max_string_length);
        }

        $lines[] = $this->indent($depth) . ']';

        return implode(PHP_EOL, $lines);
    }

    protected function object(object $value, int $depth, \SplObjectStorage $objects, int $max_depth, int $max_items, int $max_string_length) : string
    {
        if ($objects->contains($value))
        {
            return $this->meta('*RECURSION*');
        }

        $objects->attach($value);
        $reflection = new \ReflectionObject($value);
        $properties = $reflection->getProperties();
        $lines = [$this->type('object') . '(' . $reflection->getName() . ') {'];
        $count = 0;

        foreach ($properties as $property)
        {
            if ($property->isStatic())
            {
                continue;
            }

            if ($count++ >= $max_items)
            {
                $lines[] = $this->indent($depth + 1) . $this->meta('...');
                break;
            }

            $lines[] = $this->indent($depth + 1)
                . $this->key($this->property_name($property))
                . ': '
                . $this->property_value($property, $value, $depth, $objects, $max_depth, $max_items, $max_string_length);
        }

        $lines[] = $this->indent($depth) . '}';
        $objects->detach($value);

        return implode(PHP_EOL, $lines);
    }

    protected function property_value(\ReflectionProperty $property, object $object, int $depth, \SplObjectStorage $objects, int $max_depth, int $max_items, int $max_string_length) : string
    {
        if (!$property->isInitialized($object))
        {
            return $this->meta('uninitialized');
        }

        try
        {
            return $this->value($property->getValue($object), $depth + 1, $objects, $max_depth, $max_items, $max_string_length);
        }
        catch (\Throwable $error)
        {
            return $this->meta('unreadable: ' . $error->getMessage());
        }
    }

    protected function property_name(\ReflectionProperty $property) : string
    {
        if ($property->isPublic())
        {
            return $property->getName();
        }

        if ($property->isProtected())
        {
            return '#' . $property->getName();
        }

        return $property->getDeclaringClass()->getShortName() . '::$' . $property->getName();
    }

    protected function resource(mixed $value) : string
    {
        return $this->meta('resource(' . get_resource_type($value) . ')');
    }

    protected function indent(int $depth) : string
    {
        return str_repeat(static::INDENT, $depth);
    }

    protected function type(string $value) : string
    {
        return $value;
    }

    protected function scalar(string $value) : string
    {
        return $value;
    }

    protected function string_value(string $value) : string
    {
        return $value;
    }

    protected function key(string $value) : string
    {
        return $value;
    }

    protected function meta(string $value) : string
    {
        return $value;
    }
}

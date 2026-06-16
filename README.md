# Assouan Dumper

Dumping utilities for the A PHP libraries.

```bash
composer require assouan/dumper
```

Requires PHP 8.5 or later.

## Usage

```php
dump($value);
dump($first, $second);

dd($value); // dumps and stops execution
```

`dump()` delegates to `A\Dumper\Dumper::dump()`. `dd()` calls `Dumper::dump()` and stops execution itself.

## Styles

The default style is automatic: ANSI colors in CLI and HTML in web contexts.

```php
use A\Dumper\Dumper;

echo Dumper::create(Dumper::TEXT)->render($value);
echo Dumper::create(Dumper::COLORED)->render($value);
echo Dumper::create(Dumper::HTML)->render($value);
```

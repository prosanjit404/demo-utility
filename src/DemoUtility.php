<?php

namespace Kafi\DemoUtility;

class DemoUtility
{
    public function hello(string $name = 'World'): string
    {
        return "Hello, {$name}! This is from DemoUtility package.";
    }

    public function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        return trim($text, '-');
    }
}
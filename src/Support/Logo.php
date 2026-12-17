<?php

declare(strict_types=1);

namespace Sloukapetr\ComgateLaravelPackage\Support;

use InvalidArgumentException;

final class Logo
{
    /**
     * Cleaned SVG markup keyed by file name.
     *
     * @var array<string, string>
     */
    private static array $cache = [];

    /**
     * @var array<string, string>
     */
    private const LABELS = [
        'visa' => 'Visa',
        'mastercard' => 'Mastercard',
        'apple-pay' => 'Apple Pay',
        'google-pay' => 'Google Pay',
        'comgate-horizontal' => 'Comgate',
        'comgate-square' => 'Comgate',
    ];

    public static function svg(string $name, string $tone = 'light', int $height = 24): string
    {
        if (! isset(self::LABELS[$name])) {
            throw new InvalidArgumentException("Unknown payment logo [{$name}].");
        }

        if (! in_array($tone, ['light', 'dark'], true)) {
            throw new InvalidArgumentException("Unknown payment logo tone [{$tone}].");
        }

        if ($height < 1) {
            throw new InvalidArgumentException('Payment logo height must be positive.');
        }

        $svg = self::contents(self::filename($name, $tone));
        $open = sprintf(
            '<svg role="img" aria-label="%s" height="%d" style="width: auto"',
            htmlspecialchars(self::LABELS[$name], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            $height,
        );
        $inlined = preg_replace('/<svg\b/', $open, $svg, 1);

        return is_string($inlined) ? $inlined : $svg;
    }

    private static function filename(string $name, string $tone): string
    {
        if ($tone === 'dark') {
            foreach ([$name.'-white', $name.'-dark', $name] as $candidate) {
                if (is_file(self::path($candidate))) {
                    return $candidate;
                }
            }
        }

        if (! is_file(self::path($name))) {
            throw new InvalidArgumentException("Unknown payment logo [{$name}].");
        }

        return $name;
    }

    private static function contents(string $file): string
    {
        if (! isset(self::$cache[$file])) {
            $svg = file_get_contents(self::path($file));

            if ($svg === false) {
                throw new InvalidArgumentException("Unable to read payment logo [{$file}].");
            }

            $svg = preg_replace('/\sxmlns:c2pa="[^"]*"/', '', $svg) ?? $svg;
            $svg = preg_replace('/<metadata\b[^>]*>.*?<\/metadata>/s', '', $svg) ?? $svg;
            self::$cache[$file] = trim($svg);
        }

        return self::$cache[$file];
    }

    private static function path(string $file): string
    {
        return dirname(__DIR__, 2).'/resources/svg/'.$file.'.svg';
    }
}

<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\Loader;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Loader::class)]
final class LoaderTest extends TestCase
{
    public function testRingRendersATrackAndAnAnimatedArc(): void
    {
        $svg = new \DOMDocument();
        self::assertTrue($svg->loadXML(Loader::ring()->toString()));

        $root = $svg->documentElement;
        self::assertNotNull($root);
        self::assertSame('http://www.w3.org/2000/svg', $root->namespaceURI);
        self::assertSame('0 0 24 24', $root->getAttribute('viewBox'));
        self::assertSame('true', $root->getAttribute('aria-hidden'));

        $circles = $root->getElementsByTagName('circle');
        self::assertCount(2, $circles);
        self::assertSame('0.18', $circles->item(0)?->getAttribute('stroke-opacity'));
        self::assertSame('currentColor', $circles->item(1)?->getAttribute('stroke'));
        self::assertSame('0.72 0.28', $circles->item(1)?->getAttribute('stroke-dasharray'));

        $class = $circles->item(1)?->getAttribute('class');
        self::assertSame('atelier-loader-ring-arc', $class);

        $style = $root->getElementsByTagName('style')->item(0)?->textContent ?? '';
        self::assertStringContainsString('prefers-reduced-motion: no-preference', $style);
        self::assertStringContainsString('.'.$class, $style);
        self::assertStringContainsString('rotate(360deg)', $style);
    }
}

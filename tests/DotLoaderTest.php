<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\DotProfile;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\CssAnimation;
use Atelier\Svg\Loader\Internal\DotRenderer;
use Atelier\Svg\Loader\Loader;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Loader::class)]
#[CoversClass(DotLoader::class)]
#[CoversClass(DotProfile::class)]
#[CoversClass(DotRenderer::class)]
#[CoversClass(CssAnimation::class)]
#[CoversClass(InvalidArgumentException::class)]
final class DotLoaderTest extends TestCase
{
    /** @return iterable<string, array{DotLoader}> */
    public static function loaders(): iterable
    {
        foreach (DotLoader::cases() as $loader) {
            yield $loader->name => [$loader];
        }
    }

    #[DataProvider('loaders')]
    public function testRendersEachDotLoader(DotLoader $loader): void
    {
        foreach ([0.0, 0.5, 1.0] as $density) {
            $profile = new DotProfile(density: $density);
            $svg = new \DOMDocument();
            self::assertTrue($svg->loadXML(Loader::dots($loader, $profile)->toString()));

            $root = $svg->documentElement;
            self::assertNotNull($root);
            self::assertSame('0 0 24 24', $root->getAttribute('viewBox'));
            self::assertSame('1em', $root->getAttribute('width'));
            self::assertSame('1em', $root->getAttribute('height'));
            self::assertSame('true', $root->getAttribute('aria-hidden'));
            self::assertCount((int) (3 + 2 * $density), $root->getElementsByTagName('circle'));

            $style = $root->getElementsByTagName('style')->item(0)?->textContent ?? '';
            self::assertStringContainsString('prefers-reduced-motion: no-preference', $style);
            foreach ($root->getElementsByTagName('circle') as $circle) {
                self::assertStringContainsString('.'.$circle->getAttribute('class').'{', $style);
            }
        }
    }

    public function testInstanceParametersScopeDifferentAnimationsAndReuseIdenticalOnes(): void
    {
        $default = Loader::dots(DotLoader::DotLemniscate)->toString();
        $custom = Loader::dots(DotLoader::DotLemniscate, new DotProfile(speed: 1.5, amplitude: 0.5))->toString();
        self::assertSame($default, Loader::dots(DotLoader::DotLemniscate)->toString());
        self::assertSame(1, substr_count($default, '@keyframes'));
        self::assertSame(1, substr_count($custom, '@keyframes'));
        self::assertSame(1, preg_match('/@keyframes (atelier-loader-k-[a-f0-9]+)/', $default, $match));
        self::assertStringNotContainsString($match[1], $custom);
    }

    public function testTaperReducesTrailingDotRadiusAndOpacity(): void
    {
        $profile = new DotProfile(roundness: 0, density: 1, linearity: 1, dimOpacity: 0.3);
        $svg = new \DOMDocument();
        self::assertTrue($svg->loadXML(Loader::dots(DotLoader::DotChaseRing, $profile)->toString()));

        $circles = $svg->getElementsByTagName('circle');
        $first = $circles->item(0);
        $last = $circles->item(4);
        self::assertNotNull($first);
        self::assertNotNull($last);
        self::assertEqualsWithDelta((float) $first->getAttribute('r') / 2, (float) $last->getAttribute('r'), 0.001);
        self::assertSame('0.3', $last->getAttribute('opacity'));
        self::assertStringContainsString('linear', $svg->getElementsByTagName('style')->item(0)?->textContent ?? '');
    }

    /** @return iterable<string, array{array<string, float>}> */
    public static function invalidProfiles(): iterable
    {
        yield 'non-finite dial' => [['gap' => NAN]];
        yield 'negative dial' => [['thickness' => -0.01]];
        yield 'dial above range' => [['dimOpacity' => 1.01]];
        yield 'non-finite speed' => [['speed' => INF]];
        yield 'speed below range' => [['speed' => 0.24]];
        yield 'speed above range' => [['speed' => 2.51]];
    }

    /** @param array<string, float> $settings */
    #[DataProvider('invalidProfiles')]
    public function testRejectsInvalidSettings(array $settings): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DotProfile(...$settings);
    }
}

<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\DotAnimation;
use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\CatalogRenderer;
use Atelier\Svg\Loader\Internal\CssAnimation;
use Atelier\Svg\Loader\Internal\DotRenderer;
use Atelier\Svg\Loader\Internal\DualFormatRenderer;
use Atelier\Svg\Loader\Loader;
use Atelier\Svg\Loader\Mechanical;
use Atelier\Svg\Loader\Progress;
use Atelier\Svg\Loader\Signal;
use Atelier\Svg\Loader\Spinner;
use Atelier\Svg\Loader\Style;
use Atelier\Svg\Loader\Trace;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Style::class)]
#[CoversClass(Loader::class)]
#[CoversClass(CatalogRenderer::class)]
#[CoversClass(CssAnimation::class)]
#[CoversClass(DotAnimation::class)]
#[CoversClass(DotRenderer::class)]
#[CoversClass(DualFormatRenderer::class)]
final class StyleTest extends TestCase
{
    /** @return iterable<string, array{\UnitEnum}> */
    public static function designs(): iterable
    {
        foreach ([Spinner::class, Trace::class, Signal::class, Mechanical::class, DotLoader::class, Progress::class] as $family) {
            foreach ($family::cases() as $design) {
                yield $family.'::'.$design->name => [$design];
            }
        }
    }

    private static function render(\UnitEnum $design, Style $style): string
    {
        return (match (true) {
            $design instanceof Spinner => Loader::spinner($design, style: $style),
            $design instanceof Trace => Loader::trace($design, style: $style),
            $design instanceof Signal => Loader::signal($design, style: $style),
            $design instanceof Mechanical => Loader::mechanical($design, style: $style),
            $design instanceof Progress => Loader::progress($design, appearance: $style),
            $design instanceof DotLoader => Loader::dots($design, style: $style),
        })->toString();
    }

    #[DataProvider('designs')]
    public function testSharedControls(\UnitEnum $design): void
    {
        $svg = self::render($design, new Style(color: '#086b74', opacity: 0.6, size: 32));
        $dom = new \DOMDocument();
        self::assertTrue($dom->loadXML($svg));
        $root = $dom->documentElement;
        self::assertSame('#086b74', $root->getAttribute('color'));
        self::assertSame('0.6', $root->getAttribute('opacity'));
        self::assertSame('32', $root->getAttribute('height'));
        self::assertSame(in_array($design, [Progress::Bar, Progress::Segments], true) ? '256' : '32', $root->getAttribute('width'));
        self::assertNotSame(self::render($design, new Style()), self::render($design, new Style(thickness: 1)));
        self::assertNotSame(self::render($design, new Style(linearity: 0)), self::render($design, new Style(linearity: 1)));

        if (!in_array($design, [Spinner::ElasticRing, Mechanical::CubeWireframe, Mechanical::Metronome, Progress::Ring, Progress::Bar, Progress::Polygon], true)) {
            self::assertNotSame(self::render($design, new Style(gap: 0)), self::render($design, new Style(gap: 1)));
        }
    }

    public function testReusableFluentSettings(): void
    {
        $base = Loader::weaveShuttle()->color('#16857e')->opacity(0.35)->size(48);
        self::assertSame(Loader::dots(DotLoader::DotWeaveShuttle, style: new Style(color: '#16857e', opacity: 0.35, size: 48, gap: 1))->toString(), $base->gap(1)->svg());
        self::assertStringNotContainsString('width="48"', $base->size(20)->svg());
        self::assertStringContainsString('width="48"', $base->svg());
    }

    public function testFluentOverridesKeepOtherStyleSettings(): void
    {
        $style = new Style(color: 'red', opacity: 0.6, size: 48, thickness: 0.2, gap: 1, linearity: 0, stagger: 0);
        $base = new DotAnimation(DotLoader::DotPulseTrain, style: $style);
        $expected = Loader::pulseTrain()
            ->color('blue')
            ->opacity(0.6)
            ->size(48)
            ->thickness(0.2)
            ->gap(0)
            ->linearity(0)
            ->stagger(0);

        self::assertSame($expected->svg(), $base->color('blue')->gap(0)->svg());
        self::assertSame(Loader::dots(DotLoader::DotPulseTrain, style: $style)->toString(), $base->svg());
    }

    public function testStaggerAndSpacingReachTheEqualizerInBothFormats(): void
    {
        foreach ([AnimationMode::Css, AnimationMode::Smil] as $mode) {
            $sync = Loader::audioEqualizer($mode, style: new Style(stagger: 0))->toString();
            self::assertNotSame($sync, Loader::audioEqualizer($mode, style: new Style(stagger: 1))->toString());
            self::assertNotSame($sync, Loader::audioEqualizer($mode, style: new Style(gap: 1, stagger: 0))->toString());
        }
    }

    /** @return iterable<string, array{array<string, mixed>}> */
    public static function invalidSettings(): iterable
    {
        yield 'blank' => [['color' => ' ']];
        yield 'zero size' => [['size' => 0]];
        yield 'negative gap' => [['gap' => -0.1]];
        yield 'opacity' => [['opacity' => 1.1]];
        yield 'infinite' => [['thickness' => \INF]];
        yield 'nan' => [['linearity' => \NAN]];
    }

    #[DataProvider('invalidSettings')]
    public function testValidation(array $values): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Style(...$values);
    }
}

<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\CatalogRenderer;
use Atelier\Svg\Loader\Internal\CssAnimation;
use Atelier\Svg\Loader\Internal\DualFormatRenderer;
use Atelier\Svg\Loader\Loader;
use Atelier\Svg\Loader\Mechanical;
use Atelier\Svg\Loader\Progress;
use Atelier\Svg\Loader\ProgressAnimation;
use Atelier\Svg\Loader\Signal;
use Atelier\Svg\Loader\Spinner;
use Atelier\Svg\Loader\Trace;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Loader::class)]
#[CoversClass(ProgressAnimation::class)]
#[CoversClass(CatalogRenderer::class)]
#[CoversClass(CssAnimation::class)]
#[CoversClass(DualFormatRenderer::class)]
#[CoversClass(InvalidArgumentException::class)]
final class CatalogTest extends TestCase
{
    /** @return iterable<string, array{Spinner|Trace|Signal|Mechanical, string, int}> */
    public static function animations(): iterable
    {
        yield 'ring' => [Spinner::Ring, 'circle', 2];
        yield 'elastic ring' => [Spinner::ElasticRing, 'circle', 1];
        yield 'radial ticks' => [Spinner::RadialTicks, 'line', 12];
        yield 'concentric arcs' => [Spinner::ConcentricArcs, 'circle', 3];
        foreach (Trace::cases() as $trace) {
            yield $trace->name => [$trace, 'path', 2];
        }
        yield 'wave bars' => [Signal::WaveBars, 'rect', 5];
        yield 'equalizer' => [Signal::AudioEqualizer, 'rect', 25];
        yield 'morse' => [Signal::MorseSignal, 'rect', 4];
        yield 'scan' => [Signal::BarcodeScan, 'line', 1];
        yield 'cube' => [Mechanical::CubeWireframe, 'line', 12];
        yield 'corner chase' => [Mechanical::CornerChase, 'rect', 2];
        yield 'metronome' => [Mechanical::Metronome, 'line', 1];
        yield 'nested squares' => [Mechanical::NestedSquares, 'rect', 3];
    }

    public function testSpeedScalesDurationAndPhaseTogether(): void
    {
        $normal = Loader::signal(Signal::BarcodeScan)->toString();
        $slow = Loader::signal(Signal::BarcodeScan, speed: 0.5)->toString();
        $fast = Loader::signal(Signal::BarcodeScan, speed: 2)->toString();
        self::assertStringContainsString('1.4s ease-in-out', $normal);
        self::assertStringContainsString('2.8s ease-in-out', $slow);
        self::assertStringContainsString('0.7s ease-in-out', $fast);
        self::assertStringContainsString('0.5s steps(2,end) -0.5s', Loader::signal(Signal::AudioEqualizer, speed: 2)->toString());
        self::assertStringContainsString('1.3s linear', Loader::mechanical(Mechanical::CubeWireframe, speed: 2)->toString());
        self::assertStringContainsString('0.175s linear', Loader::progress(Progress::Bar, 0.5, speed: 2)->toString());
    }

    public function testRingSpeedsCanCoexistInline(): void
    {
        $fast = Loader::spinner(Spinner::Ring, speed: 2)->toString();
        self::assertSame($fast, Loader::ring(speed: 2)->toString());
        self::assertStringContainsString('0.425s linear', $fast);
        self::assertStringNotContainsString('class="atelier-loader-ring-arc"', $fast);
    }

    public function testSpeedAppliesToSmilAndLeavesStaticFramesAlone(): void
    {
        $equalizer = Loader::audioEqualizer(AnimationMode::Smil, speed: 2)->toString();
        self::assertStringContainsString('begin="-0.5s"', $equalizer);
        self::assertStringContainsString('dur="0.5s"', $equalizer);
        self::assertStringContainsString('dur="5.2s"', Loader::cubeWireframe(AnimationMode::Smil, speed: 0.5)->toString());
        self::assertSame(Loader::cubeWireframe(AnimationMode::Static)->toString(), Loader::cubeWireframe(AnimationMode::Static, speed: 2)->toString());
    }

    public function testInvalidSpeedIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Loader::trace(Trace::InfinityLoop, speed: 0);
    }

    #[DataProvider('animations')]
    public function testRendersAnAccessibleDecorativeAnimation(Spinner|Trace|Signal|Mechanical $design, string $shape, int $count): void
    {
        $document = match (true) {
            $design instanceof Spinner => Loader::spinner($design),
            $design instanceof Trace => Loader::trace($design),
            $design instanceof Signal => Loader::signal($design),
            $design instanceof Mechanical => Loader::mechanical($design),
        };
        $root = self::parse($document->toString());
        self::assertSame('true', $root->getAttribute('aria-hidden'));
        self::assertCount($count, $root->getElementsByTagName($shape));
        self::assertStringContainsString('prefers-reduced-motion: no-preference', $root->textContent);
    }

    /** @return iterable<string, array{Progress, string, int, int}> */
    public static function designs(): iterable
    {
        yield 'ring' => [Progress::Ring, 'circle', 1, 2];
        yield 'bar' => [Progress::Bar, 'line', 1, 2];
        yield 'segments' => [Progress::Segments, 'rect', 5, 10];
        yield 'polygon' => [Progress::Polygon, 'path', 1, 2];
    }

    #[DataProvider('designs')]
    public function testProgressRendersEndpointsAndExposesItsValue(Progress $design, string $shape, int $empty, int $full): void
    {
        $zero = self::parse(Loader::progress($design, 0, 'Upload', from: null)->toString());
        $complete = self::parse(Loader::progress($design, 1, 'Upload', from: null)->toString());
        $mid = self::parse(Loader::progress($design, 0.47, 'Upload', from: null)->toString());
        self::assertCount($empty, $zero->getElementsByTagName($shape));
        self::assertCount($full, $complete->getElementsByTagName($shape));
        self::assertSame('progressbar', $mid->getAttribute('role'));
        self::assertSame('Upload', $mid->getAttribute('aria-label'));
        self::assertSame('0', $zero->getAttribute('aria-valuenow'));
        self::assertSame('100', $complete->getAttribute('aria-valuenow'));
        self::assertSame('47', $mid->getAttribute('aria-valuenow'));
        self::assertCount(0, $mid->getElementsByTagName('style'));
        if (Progress::Segments === $design) {
            $last = $mid->getElementsByTagName($shape)->item(5);
            self::assertNotNull($last);
            self::assertEqualsWithDelta(5.6, (float) $last->getAttribute('width'), 0.001);
        } else {
            self::assertSame('0.47 1', $mid->getElementsByTagName($shape)->item(1)?->getAttribute('stroke-dasharray'));
        }
    }

    /** @return iterable<string, array{Progress}> */
    public static function progressStyles(): iterable
    {
        foreach (Progress::cases() as $style) {
            yield $style->name => [$style];
        }
    }

    #[DataProvider('progressStyles')]
    public function testProgressWithoutAValueLoops(Progress $design): void
    {
        $root = self::parse(Loader::progress($design)->toString());

        self::assertSame('true', $root->getAttribute('aria-hidden'));
        self::assertFalse($root->hasAttribute('aria-valuenow'));
        self::assertStringContainsString('prefers-reduced-motion: no-preference', $root->textContent);
        self::assertStringContainsString('infinite', $root->textContent);
    }

    public function testProgressRingRetainsItsSvgRotationCenterDuringDashAnimation(): void
    {
        $root = self::parse(Loader::progress(Progress::Ring)->toString());
        $ring = $root->getElementsByTagName('circle')->item(1);
        self::assertNotNull($ring);
        self::assertTrue($ring->hasAttribute('transform'));
        self::assertStringContainsString('stroke-dashoffset:', $root->textContent);
        self::assertStringNotContainsString('transform-origin:', $root->textContent);
        self::assertStringNotContainsString('transform-box:', $root->textContent);
    }

    #[DataProvider('progressStyles')]
    public function testProgressAnimatesOnceAndKeepsItsAccessibleValue(Progress $design): void
    {
        foreach ([[0.2, 0.7], [0.7, 0.0]] as [$from, $to]) {
            $root = self::parse(Loader::progress($design, $to, from: $from)->toString());
            self::assertSame((string) ($to * 100), $root->getAttribute('aria-valuenow'));
            self::assertCount(1, $root->getElementsByTagName('style'));
            self::assertStringContainsString('prefers-reduced-motion: no-preference', $root->textContent);
            self::assertStringContainsString('0.35s linear 0s 1', $root->textContent);
            self::assertStringNotContainsString('infinite', $root->textContent);
        }
    }

    public function testRejectsAnInvalidStartingValue(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Loader::progress(Progress::Ring, 0.5, from: INF);
    }

    /** @return iterable<array{float, string}> */
    public static function invalidProgress(): iterable
    {
        yield [NAN, 'Upload'];
        yield [-0.01, 'Upload'];
        yield [1.01, 'Upload'];
        yield [0.5, ' '];
    }

    #[DataProvider('invalidProgress')]
    public function testRejectsInvalidProgress(float $value, string $label): void
    {
        $this->expectException(InvalidArgumentException::class);

        Loader::progress(Progress::Ring, $value, $label);
    }

    private static function parse(string $markup): \DOMElement
    {
        $svg = new \DOMDocument();
        self::assertTrue($svg->loadXML($markup));
        self::assertNotNull($svg->documentElement);

        return $svg->documentElement;
    }
}

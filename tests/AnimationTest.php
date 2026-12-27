<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\Animation;
use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\DotAnimation;
use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\DotProfile;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Loader;
use Atelier\Svg\Loader\Mechanical;
use Atelier\Svg\Loader\PresetAnimation;
use Atelier\Svg\Loader\Progress;
use Atelier\Svg\Loader\ProgressAnimation;
use Atelier\Svg\Loader\Signal;
use Atelier\Svg\Loader\Spinner;
use Atelier\Svg\Loader\Style;
use Atelier\Svg\Loader\Trace;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Animation::class)]
#[CoversClass(PresetAnimation::class)]
#[CoversClass(ProgressAnimation::class)]
#[CoversClass(DotAnimation::class)]
#[CoversClass(Loader::class)]
final class AnimationTest extends TestCase
{
    /** @return iterable<string, array{string, \UnitEnum}> */
    public static function designs(): iterable
    {
        foreach ([Spinner::class, Trace::class, Signal::class, Mechanical::class, Progress::class, DotLoader::class] as $family) {
            foreach ($family::cases() as $design) {
                $method = match (true) {
                    $design instanceof DotLoader => lcfirst(substr($design->name, 3)),
                    $design instanceof Progress => 'progress'.$design->name,
                    default => lcfirst($design->name),
                };

                yield $method => [$method, $design];
            }
        }
    }

    #[DataProvider('designs')]
    public function testNamedFactoryMatchesFamilyRenderer(string $method, \UnitEnum $design): void
    {
        $base = Loader::$method();
        self::assertInstanceOf(Animation::class, $base);
        $original = $base->svg();
        $custom = $base
            ->color('#127d94')
            ->size(32)
            ->opacity(0.7)
            ->speed(1.5)
            ->thickness(0.6)
            ->linearity(0.5)
            ->gap(0.3)
            ->stagger(0.4);

        $style = new Style(color: '#127d94', opacity: 0.7, size: 32, thickness: 0.6, gap: 0.3, linearity: 0.5, stagger: 0.4);
        $expected = match (true) {
            $design instanceof Spinner => Loader::spinner($design, 1.5, $style),
            $design instanceof Trace => Loader::trace($design, 1.5, $style),
            $design instanceof Signal => Loader::signal($design, 1.5, $style),
            $design instanceof Mechanical => Loader::mechanical($design, 1.5, $style),
            $design instanceof Progress => Loader::progress($design, speed: 1.5, appearance: $style),
            $design instanceof DotLoader => Loader::dots($design, new DotProfile(speed: 1.5), $style),
        };
        self::assertSame($expected->toString(), $custom->svg());
        self::assertSame($original, $base->svg());
        self::assertNotSame($original, $custom->svg());
        $custom->document()->getRootElement()?->setAttribute('id', 'edited');
        self::assertSame($expected->toString(), $custom->document()->toString());
    }

    public function testProgressKeepsTheLoopReusable(): void
    {
        foreach (Progress::cases() as $design) {
            $method = 'progress'.$design->name;
            $base = Loader::$method()->size(20);
            $measured = $base->value(0.65, label: 'Upload', from: 0.25);
            $xml = new \DOMDocument();
            self::assertTrue($xml->loadXML($measured->svg()));
            $root = $xml->documentElement;
            self::assertSame('progressbar', $root->getAttribute('role'));
            self::assertSame('Upload', $root->getAttribute('aria-label'));
            self::assertSame('65', $root->getAttribute('aria-valuenow'));
            self::assertSame('20', $root->getAttribute('height'));
            self::assertStringContainsString('aria-hidden="true"', $base->svg());
            self::assertStringNotContainsString('@keyframes', $measured->value(0.65, from: null)->svg());
        }
    }

    public function testDotColorsOverrideOnlyTheSelectedPositions(): void
    {
        $base = Loader::weaveShuttle()->color('blue');
        $custom = $base->dotColor(0, 'red')->dotColor(2, 'purple')->dotColor(0, 'orange');
        self::assertStringContainsString('--loader-palette-0: orange', $custom->svg());
        self::assertStringContainsString('--loader-palette-2: purple', $custom->svg());
        self::assertStringNotContainsString('--loader-palette-0:', $base->svg());
    }

    public function testOutputModeSurvivesStyleChanges(): void
    {
        $base = Loader::audioEqualizer(AnimationMode::Smil);
        $styled = $base->style(new Style(size: 48, color: 'teal'))->speed(2);
        self::assertStringContainsString('<animate ', $styled->svg());
        self::assertSame(Loader::audioEqualizer(AnimationMode::Smil, 2, new Style(size: 48, color: 'teal'))->toString(), $styled->svg());
    }

    public function testSpeedIsValidatedBeforeRendering(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Loader::ring()->speed(\INF);
    }

    public function testInvalidPosition(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Loader::fadeWave()->dotColor(5, 'red');
    }

    public function testInvalidColor(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Loader::fadeWave()->dotColor(1, 'blue; color: red');
    }
}

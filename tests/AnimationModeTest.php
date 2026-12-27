<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\Internal\CssAnimation;
use Atelier\Svg\Loader\Internal\DualFormatRenderer;
use Atelier\Svg\Loader\Loader;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Loader::class)]
#[CoversClass(DualFormatRenderer::class)]
#[CoversClass(CssAnimation::class)]
final class AnimationModeTest extends TestCase
{
    public function testCubeSmilPreservesTransformOrderAndUnwrapsAngles(): void
    {
        $svg = self::parse(Loader::cubeWireframe(AnimationMode::Smil)->toString());
        self::assertCount(12, $svg->getElementsByTagName('line'));
        self::assertCount(36, $svg->getElementsByTagName('animateTransform'));
        self::assertCount(0, $svg->getElementsByTagName('style'));

        foreach ($svg->getElementsByTagName('g') as $edge) {
            $tracks = [];
            foreach ($edge->getElementsByTagName('animateTransform') as $track) {
                $tracks[] = $track->getAttribute('type');
                self::assertCount(17, explode(';', $track->getAttribute('values')));
                self::assertSame('indefinite', $track->getAttribute('repeatCount'));
                if ('rotate' === $track->getAttribute('type')) {
                    $previous = null;
                    foreach (explode(';', $track->getAttribute('values')) as $value) {
                        $angle = (float) $value;
                        if (null !== $previous) {
                            self::assertLessThan(30, abs($angle - $previous));
                        }
                        $previous = $angle;
                    }
                }
            }
            self::assertSame(['translate', 'rotate', 'scale'], $tracks);
        }
    }

    public function testEqualizerSmilUsesDiscreteOpacityAndColumnDelays(): void
    {
        $svg = self::parse(Loader::audioEqualizer(AnimationMode::Smil)->toString());
        self::assertCount(25, $svg->getElementsByTagName('rect'));
        self::assertCount(13, $svg->getElementsByTagName('animate'));
        self::assertCount(0, $svg->getElementsByTagName('style'));
        $delays = [];
        foreach ($svg->getElementsByTagName('animate') as $track) {
            self::assertSame('opacity', $track->getAttribute('attributeName'));
            self::assertSame('discrete', $track->getAttribute('calcMode'));
            self::assertSame('0.16;0.58;1;1;0.58;0.16', $track->getAttribute('values'));
            $times = array_map('floatval', explode(';', $track->getAttribute('keyTimes')));
            self::assertCount(6, $times);
            self::assertSame(0.0, $times[0]);
            self::assertSame(1.0, $times[5]);
            self::assertLessThan($times[2], $times[1]);
            self::assertLessThan($times[4], $times[3]);
            $delays[] = $track->getAttribute('begin');
        }
        self::assertCount(5, array_unique($delays));
    }

    public function testStaticModePreservesGeometryWithoutAnimation(): void
    {
        $cube = self::parse(Loader::cubeWireframe(AnimationMode::Static)->toString());
        self::assertCount(12, $cube->getElementsByTagName('line'));
        self::assertCount(0, $cube->getElementsByTagName('animateTransform'));
        self::assertCount(0, $cube->getElementsByTagName('style'));
        foreach ($cube->getElementsByTagName('g') as $edge) {
            self::assertStringContainsString('translate(', $edge->getAttribute('transform'));
        }

        $equalizer = self::parse(Loader::audioEqualizer(AnimationMode::Static)->toString());
        self::assertCount(25, $equalizer->getElementsByTagName('rect'));
        self::assertCount(0, $equalizer->getElementsByTagName('animate'));
        self::assertCount(0, $equalizer->getElementsByTagName('style'));
    }

    private static function parse(string $markup): \DOMElement
    {
        $svg = new \DOMDocument();
        self::assertTrue($svg->loadXML($markup));
        self::assertNotNull($svg->documentElement);

        return $svg->documentElement;
    }
}

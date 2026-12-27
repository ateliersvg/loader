<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Tests;

use Atelier\Svg\Loader\DotAnimation;
use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\DotProfile;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Loader;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(DotAnimation::class)]
#[CoversClass(Loader::class)]
final class DotAnimationTest extends TestCase
{
    /** @return iterable<string, array{DotLoader}> */
    public static function designs(): iterable
    {
        foreach (DotLoader::cases() as $design) {
            yield lcfirst(substr($design->name, 3)) => [$design];
        }
    }

    #[DataProvider('designs')]
    public function testShortcutsMatchExistingRenderer(DotLoader $design): void
    {
        $method = lcfirst(substr($design->name, 3));
        $animation = Loader::$method();
        $custom = $animation
            ->dots(5)
            ->speed(0.7)
            ->thickness(0.2)
            ->gap(0.3)
            ->taper(0.75)
            ->linearity(1)
            ->amplitude(0.8)
            ->stagger(0.4)
            ->dimOpacity(0.1);

        $profile = new DotProfile(thickness: 0.2, gap: 0.3, roundness: 0.25, density: 1, speed: 0.7, linearity: 1, amplitude: 0.8, stagger: 0.4, dimOpacity: 0.1);
        self::assertSame(Loader::dots($design, $profile)->toString(), $custom->svg());
        self::assertSame(Loader::dots($design)->toString(), $animation->svg());
    }

    public function testDotCountAndIndependentDocuments(): void
    {
        $base = Loader::weaveShuttle()->dots(3);
        foreach ([3, 4, 5] as $dots) {
            $animation = $base->dots($dots);
            $animation->document()->getRootElement()?->setAttribute('id', 'demo');
            self::assertStringNotContainsString('id="demo"', $animation->svg());
            self::assertSame($dots, substr_count($animation->svg(), '<circle'));
        }
    }

    /** @return iterable<string, array{string, int|float}> */
    public static function invalidSettings(): iterable
    {
        yield 'too few' => ['dots', 2];
        yield 'too many' => ['dots', 6];
        yield 'negative taper' => ['taper', -0.01];
        yield 'large taper' => ['taper', 1.01];
        yield 'invalid taper' => ['taper', \NAN];
        yield 'invalid speed' => ['speed', 0];
        yield 'invalid amplitude' => ['amplitude', \INF];
    }

    #[DataProvider('invalidSettings')]
    public function testSettingsAreValidatedImmediately(string $method, int|float $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        Loader::weaveShuttle()->$method($value);
    }
}

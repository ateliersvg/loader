<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Internal;

use Atelier\Svg\Document;
use Atelier\Svg\Element\Shape\CircleElement;
use Atelier\Svg\Element\Structural\GroupElement;
use Atelier\Svg\Element\SvgElement;
use Atelier\Svg\Loader\DotLoader;
use Atelier\Svg\Loader\DotProfile;
use Atelier\Svg\Loader\Style;

/** @internal */
final class DotRenderer
{
    private const float CENTER = 12.0;
    private const float USABLE = 21.0;

    private readonly SvgElement $root;
    private readonly CssAnimation $animation;
    private readonly int $count;
    private readonly float $radius;
    private readonly float $pitch;
    private readonly float $start;
    private readonly string $easing;
    private readonly float $gap;
    private readonly float $stagger;
    private readonly float $speed;

    public function __construct(private readonly DotProfile $profile, private readonly Style $style = new Style(), ?float $speed = null)
    {
        $this->speed = $speed ?? $profile->speed;
        $this->root = new SvgElement();
        $this->animation = new CssAnimation();
        $this->gap = $style->gap ?? $profile->gap;
        $this->stagger = $style->stagger ?? $profile->stagger;
        $this->count = (int) round(self::lerp(3, 5, $profile->density));
        $gapRatio = self::lerp(0.22, 0.95, $this->gap);
        $maxRadius = self::USABLE / (2 * (1 + ($this->count - 1) * (1 + $gapRatio)));
        // Preserve the default spacing. In dense rows, let thicker dots use
        // some of the free space between centres without touching each other.
        $thickness = $style->thickness ?? $profile->thickness;
        $base = min(2.05, $maxRadius);
        $this->radius = $thickness <= 0.5
            ? self::lerp(min(1.35, 0.9 * $base), $base, 2 * $thickness)
            : self::lerp($base, min(2.75, self::USABLE / (2 * $this->count + 0.4)), 2 * $thickness - 1);
        $this->pitch = min(2 * $this->radius * (1 + $gapRatio), (self::USABLE - 2 * $this->radius) / ($this->count - 1));
        $this->start = self::CENTER - ($this->count - 1) * $this->pitch / 2;

        $this->easing = $style->easing('linear', $profile->linearity);
    }

    public function render(DotLoader $loader): Document
    {
        $this->root->setAttribute('xmlns', 'http://www.w3.org/2000/svg');
        $this->root->setAttribute('viewBox', '0 0 24 24');
        $this->root->setAttribute('width', '1em');
        $this->root->setAttribute('height', '1em');
        $this->root->setAttribute('aria-hidden', 'true');
        $this->root->setFocusable(false);
        $this->style->apply($this->root);

        match ($loader) {
            DotLoader::DotScalePulse => $this->scalePulse(),
            DotLoader::DotFadeWave => $this->fadeWave(),
            DotLoader::DotCaterpillar => $this->caterpillar(),
            DotLoader::DotPulseTrain => $this->pulseTrain(),
            DotLoader::DotLeapfrog => $this->leapfrog(),
            DotLoader::DotWeaveShuttle => $this->weaveShuttle(),
            DotLoader::DotAccordion => $this->accordion(),
            DotLoader::DotCascadeDrop => $this->cascadeDrop(),
            DotLoader::DotOrbitPulse => $this->orbitPulse(),
            DotLoader::DotChaseRing => $this->chaseRing(),
            DotLoader::DotStarburst => $this->starburst(),
            DotLoader::DotCrossWeave => $this->crossWeave(),
            DotLoader::DotPolygonMorph => $this->polygonMorph(),
            DotLoader::DotVertexRelay => $this->vertexRelay(),
            DotLoader::DotSineRibbon => $this->sineRibbon(),
            DotLoader::DotLemniscate => $this->lemniscate(),
        };

        $this->animation->attachTo($this->root);

        return (new Document($this->root))->setOmitXmlDeclaration(true);
    }

    private function scalePulse(): void
    {
        $dim = self::pose(0, 0, self::lerp(0.68, 0.14, $this->profile->amplitude), $this->profile->dimOpacity);
        $this->row(['0%,100%' => $dim, '50%' => self::pose(0, 0, 1, 1)], 1.2, 0.78);
    }

    private function fadeWave(): void
    {
        $dim = CssAnimation::number($this->profile->dimOpacity);
        $peak = CssAnimation::number(self::lerp(0.55, 1.0, $this->profile->amplitude));
        $this->row(['0%,68%,100%' => 'opacity:'.$dim, '28%' => 'opacity:'.$peak], 1.25, 0.85);
    }

    private function caterpillar(): void
    {
        $span = 2 * $this->radius + ($this->count - 1) * $this->pitch;
        $maxShift = min(4.8, self::USABLE - $span + 2.4, 24 - $span - 0.28 * $this->radius);
        $shift = self::lerp(1.2, $maxShift, $this->profile->amplitude);
        $this->row([
            '0%,100%' => self::pose(0, 0, 1, max($this->profile->dimOpacity, 0.45)),
            '45%' => self::pose($shift, 0, 1.14, 1),
        ], 1.3, 0.72, offsetX: -$shift / 2, startAtLoopEnd: false);
    }

    private function pulseTrain(): void
    {
        $lift = self::lerp(1.5, 7.5, $this->profile->amplitude);
        $swell = self::lerp(1.1, 1.38, $this->profile->amplitude);
        $this->row([
            '0%,58%,100%' => self::pose(0, 0, 0.88, $this->profile->dimOpacity),
            '26%' => self::pose(0, -$lift, $swell, 1),
        ], 1.25, 0.8, offsetY: $lift / 2);
    }

    private function leapfrog(): void
    {
        $arc = self::lerp(3.0, 9.5, $this->profile->amplitude);
        $duration = $this->duration($this->count * 0.55);
        $frames = [
            '0%' => self::pose(0, 0),
            self::percent(0.5 / $this->count) => self::pose(($this->count - 1) * $this->pitch / 2, -$arc),
        ];
        for ($step = 1; $step < $this->count; ++$step) {
            $frames[self::percent($step / $this->count)] = self::pose(($this->count - $step) * $this->pitch, 0);
        }
        $frames['100%'] = self::pose(0, 0);

        for ($i = 0; $i < $this->count; ++$i) {
            $dot = $this->dot($i, $this->start, self::CENTER + $arc / 2, staticRow: true);
            $this->animation->animate($dot, $frames, $duration, $this->easing, -$duration * $i / $this->count);
        }
    }

    private function weaveShuttle(): void
    {
        $arc = self::lerp(2.5, 7.5, $this->profile->amplitude);
        $duration = $this->duration($this->count * 0.65);
        $legs = $this->count - 1;
        $frames = ['0%' => self::pose(0, 0)];
        for ($step = 0; $step < 2 * $legs; ++$step) {
            $forward = $step < $legs;
            $leg = $forward ? $step : 2 * $legs - 1 - $step;
            $lift = (0 === $leg % 2 ? -1 : 1) * ($forward ? 1 : -1) * $arc;
            $frames[self::percent(($step + 0.5) / (2 * $legs))] = self::pose(($leg + 0.5) * $this->pitch, $lift);
            $frames[self::percent(($step + 1) / (2 * $legs))] = self::pose(($leg + (int) $forward) * $this->pitch, 0);
        }

        $shuttle = $this->dot(0, $this->start, self::CENTER);
        $this->animation->animate($shuttle, $frames, $duration, 'linear');

        for ($i = 1; $i < $this->count; ++$i) {
            $outStart = self::percent(($i - 1) / (2 * $legs));
            $outEnd = self::percent($i / (2 * $legs));
            $backStart = self::percent(0.5 + ($legs - $i) / (2 * $legs));
            $backEnd = self::percent(0.5 + ($legs - $i + 1) / (2 * $legs));
            $dot = $this->dot($i, $this->rowX($i), self::CENTER);
            $this->animation->animate($dot, [
                '0%,'.$outStart => self::pose(0, 0),
                $outEnd.','.$backStart => self::pose(-$this->pitch, 0),
                $backEnd.',100%' => self::pose(0, 0),
            ], $duration, $this->easing);
        }
    }

    private function accordion(): void
    {
        $duration = $this->duration(1.45);
        $spread = self::lerp(0.55, 1.0, $this->profile->amplitude);
        $dim = max($this->profile->dimOpacity, 0.35);
        $mid = ($this->count - 1) / 2;
        for ($i = 0; $i < $this->count; ++$i) {
            $dot = $this->dot($i, self::CENTER, self::CENTER, staticRow: true);
            $delay = -$duration * abs($i - $mid) / $mid * $this->stagger * 0.25;
            $this->animation->animate($dot, [
                '0%,100%' => self::pose(0, 0, 0.75, $dim),
                '50%' => self::pose(($i - $mid) * $this->pitch * $spread, 0, 1, 1),
            ], $duration, $this->easing, $delay);
        }
    }

    private function cascadeDrop(): void
    {
        $height = self::lerp(3.5, self::USABLE / 2 - $this->radius, $this->profile->amplitude);
        $this->row([
            '0%' => self::pose(0, -$height, 0.4, 0),
            '32%,62%' => self::pose(0, 0, 1, 1),
            '92%,100%' => self::pose(0, $height, 0.4, 0),
        ], 1.5, 0.72);
    }

    private function orbitPulse(): void
    {
        $duration = $this->duration(1.6);
        $pulse = $duration * 0.75;
        $radius = $this->orbitRadius(5.5);
        $group = $this->rotatingGroup(360, $duration, 'linear');

        $dim = self::pose(0, 0, self::lerp(0.75, 0.28, $this->profile->amplitude), $this->profile->dimOpacity);
        for ($i = 0; $i < $this->count; ++$i) {
            [$x, $y] = $this->vector($i, $radius);
            $dot = $this->dot($i, self::CENTER + $x, self::CENTER + $y, parent: $group);
            $delay = -$pulse * (1 - $i * $this->stagger / $this->count);
            $this->animation->animate($dot, ['0%,100%' => $dim, '50%' => self::pose(0, 0, 1, 1)], $pulse, $this->easing, $delay);
        }
    }

    private function chaseRing(): void
    {
        $duration = $this->duration(1.4);
        $radius = $this->orbitRadius(5.8);
        $spread = self::lerp(0.08, 0.24, $this->stagger);
        for ($i = 0; $i < $this->count; ++$i) {
            $dot = $this->dot($i, self::CENTER, self::CENTER - $radius, $this->trailingOpacity($i), staticRow: true);
            $this->animation->animate($dot, [
                'from' => 'transform:rotate(0deg)',
                'to' => 'transform:rotate(360deg)',
            ], $duration, $this->easing, -$duration * (1 - $i * $spread), 'view-box');
        }
    }

    private function starburst(): void
    {
        $duration = $this->duration(1.45);
        $reach = self::lerp(4.8, 10.2 - $this->radius, $this->profile->amplitude);
        for ($i = 0; $i < $this->count; ++$i) {
            [$x, $y] = $this->vector($i, $reach);
            $dot = $this->dot($i, self::CENTER, self::CENTER, staticRow: true);
            $this->animation->animate($dot, [
                '0%' => self::pose(0, 0, 0.35, 0),
                '22%' => 'opacity:1',
                '78%' => self::pose($x, $y, 1, 1),
                '100%' => self::pose(1.1 * $x, 1.1 * $y, 0.25, 0),
            ], $duration, $this->easing, -$duration * $i * $this->stagger * 0.65 / $this->count);
        }
    }

    private function crossWeave(): void
    {
        $duration = $this->duration(1.6);
        $reach = self::lerp(4.8, self::USABLE / 2 - $this->radius, $this->profile->amplitude);
        for ($i = 0; $i < $this->count; ++$i) {
            [$x, $y] = $this->vector($i, $reach, M_PI);
            $dot = $this->dot($i, self::CENTER, self::CENTER, staticRow: true);
            $this->animation->animate($dot, [
                '0%,100%' => self::pose(-$x, -$y, 1, 1),
                '25%,75%' => self::pose(0, 0, 0.78, max($this->profile->dimOpacity, 0.55)),
                '50%' => self::pose($x, $y, 1, 1),
            ], $duration, $this->easing, -$duration * $i * $this->stagger * 0.85 / $this->count);
        }
    }

    private function polygonMorph(): void
    {
        $duration = $this->duration(1.6);
        $outer = self::USABLE / 2 - $this->radius;
        $inner = self::lerp($outer * 0.8, max(2.0, $this->radius * 1.15), $this->profile->amplitude);
        $group = $this->rotatingGroup(360 / $this->count, $duration, $this->easing);
        for ($i = 0; $i < $this->count; ++$i) {
            [$x, $y] = $this->vector($i, $outer);
            [$dx, $dy] = $this->vector($i, $inner - $outer);
            $dot = $this->dot($i, self::CENTER + $x, self::CENTER + $y, parent: $group);
            $this->animation->animate($dot, [
                '0%,100%' => self::pose(0, 0),
                '50%' => self::pose($dx, $dy, 0.85),
            ], $duration, $this->easing);
        }
    }

    private function vertexRelay(): void
    {
        $duration = $this->duration(1.25);
        $radius = $this->orbitRadius(5.8);
        $hold = round(self::lerp(55, 85, $this->stagger)) / 100;
        $scale = self::lerp(1, 0.74, $this->profile->amplitude);
        for ($i = 0; $i < $this->count; ++$i) {
            [$x, $y] = $this->vector($i, $radius);
            [$nextX, $nextY] = $this->vector(($i + 1) % $this->count, $radius);
            $dx = $nextX - $x;
            $dy = $nextY - $y;
            $dot = $this->dot($i, self::CENTER + $x, self::CENTER + $y);
            $this->animation->animate($dot, [
                '0%' => self::pose(0, 0),
                self::percent($hold / 2) => self::pose($dx / 2, $dy / 2, $scale),
                self::percent($hold).',100%' => self::pose($dx, $dy),
            ], $duration, $this->easing);
        }
    }

    private function sineRibbon(): void
    {
        $swing = self::lerp(2.5, self::USABLE / 2 - $this->radius, $this->profile->amplitude);
        $duration = $this->duration(1.35);
        for ($i = 0; $i < $this->count; ++$i) {
            $dot = $this->dot($i, self::CENTER, $this->rowX($i));
            $this->animation->animate($dot, [
                '0%,100%' => self::pose(-$swing, 0),
                '50%' => self::pose($swing, 0),
            ], $duration, $this->easing, -$duration * $i * $this->stagger * 0.75 / $this->count);
        }
    }

    private function lemniscate(): void
    {
        $rx = self::USABLE / 2 - $this->radius;
        $ry = self::lerp(3, 9.2 - $this->radius, $this->profile->amplitude);
        $duration = $this->duration(1.9);
        $spread = self::lerp(0.14, 1, $this->stagger);
        // Keep the continuous figure eight smooth at its original default.
        $easing = ($this->style->linearity ?? $this->profile->linearity) === 0.45 ? 'linear' : $this->easing;
        $frames = [];
        for ($step = 0; $step <= 32; ++$step) {
            $phase = $step / 32;
            $angle = 2 * M_PI * $phase;
            $frames[self::percent($phase)] = self::pose($rx * sin($angle), $ry * sin(2 * $angle));
        }

        for ($i = 0; $i < $this->count; ++$i) {
            $dot = $this->dot($i, self::CENTER, self::CENTER, $this->trailingOpacity($i), staticRow: true);
            $this->animation->animate($dot, $frames, $duration, $easing, -$duration * $i * $spread / $this->count);
        }
    }

    /** @param array<string, string> $frames */
    private function row(
        array $frames,
        float $seconds,
        float $phaseSpread,
        float $offsetX = 0,
        float $offsetY = 0,
        bool $startAtLoopEnd = true,
    ): void {
        $duration = $this->duration($seconds);
        for ($i = 0; $i < $this->count; ++$i) {
            $dot = $this->dot($i, $this->rowX($i) + $offsetX, self::CENTER + $offsetY);
            $phase = $i * $this->stagger * $phaseSpread / $this->count;
            $delay = -$duration * ($startAtLoopEnd ? 1 - $phase : $phase);
            $this->animation->animate($dot, $frames, $duration, $this->easing, $delay);
        }
    }

    private function dot(
        int $index,
        float $x,
        float $y,
        float $opacity = 1,
        ?GroupElement $parent = null,
        bool $staticRow = false,
    ): CircleElement {
        $dot = new CircleElement();
        $taper = (1 - $this->profile->roundness) * 0.5 * $index / ($this->count - 1);
        $color = 0 === $index ? 'var(--loader-accent,var(--loader-color,currentColor))' : 'var(--loader-color,currentColor)';
        $dot->setCx(CssAnimation::number($x))
            ->setCy(CssAnimation::number($y))
            ->setRadius(CssAnimation::number($this->radius * (1 - $taper)))
            ->setFill(sprintf('var(--loader-palette-%d,%s)', $index, $color));

        if ($opacity < 1) {
            $dot->setOpacity($opacity);
        }

        if ($staticRow) {
            $dot->setAttribute('transform', sprintf(
                'translate(%s %s)',
                CssAnimation::number($this->rowX($index) - $x),
                CssAnimation::number(self::CENTER - $y),
            ));
        }

        ($parent ?? $this->root)->appendChild($dot);

        return $dot;
    }

    private function rotatingGroup(float $degrees, float $duration, string $easing): GroupElement
    {
        $group = new GroupElement();
        $this->root->appendChild($group);
        $this->animation->animate($group, [
            'from' => 'transform:rotate(0deg)',
            'to' => sprintf('transform:rotate(%sdeg)', CssAnimation::number($degrees)),
        ], $duration, $easing, transformBox: 'view-box');

        return $group;
    }

    private function rowX(int $index): float
    {
        return $this->start + $index * $this->pitch;
    }

    private function orbitRadius(float $minimum): float
    {
        return self::lerp($minimum, self::USABLE / 2 - $this->radius, 1 - $this->gap * 0.35);
    }

    /** @return array{float, float} */
    private function vector(int $index, float $radius, float $span = 2 * M_PI): array
    {
        $angle = -M_PI_2 + $span * $index / $this->count;

        return [$radius * cos($angle), $radius * sin($angle)];
    }

    private function trailingOpacity(int $index): float
    {
        return 1 - (1 - $this->profile->dimOpacity) * (1 - $this->profile->roundness) * $index / ($this->count - 1);
    }

    private function duration(float $seconds): float
    {
        return $seconds / $this->speed;
    }

    private static function lerp(float $low, float $high, float $t): float
    {
        return $low + ($high - $low) * $t;
    }

    private static function percent(float $position): string
    {
        return CssAnimation::number(100 * $position).'%';
    }

    private static function pose(float $x, float $y, float $scale = 1, ?float $opacity = null): string
    {
        $transform = sprintf(
            'transform:translate(%spx,%spx) scale(%s)',
            CssAnimation::number($x),
            CssAnimation::number($y),
            CssAnimation::number($scale),
        );

        return null === $opacity ? $transform : $transform.';opacity:'.CssAnimation::number($opacity);
    }
}

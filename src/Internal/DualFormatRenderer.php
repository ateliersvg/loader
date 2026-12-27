<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Internal;

use Atelier\Svg\Document;
use Atelier\Svg\Element\Animation\AnimateElement;
use Atelier\Svg\Element\Animation\AnimateTransformElement;
use Atelier\Svg\Element\Shape\LineElement;
use Atelier\Svg\Element\Shape\RectElement;
use Atelier\Svg\Element\Structural\GroupElement;
use Atelier\Svg\Element\SvgElement;
use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\Style;

/** @internal */
final class DualFormatRenderer
{
    private readonly SvgElement $root;
    private readonly CssAnimation $css;

    public function __construct(private readonly AnimationMode $mode, float $speed = 1.0, private readonly Style $style = new Style())
    {
        $this->root = new SvgElement();
        $this->root
            ->setAttribute('xmlns', 'http://www.w3.org/2000/svg')
            ->setAttribute('viewBox', '0 0 24 24')
            ->setAttribute('width', '1em')
            ->setAttribute('height', '1em')
            ->setAttribute('aria-hidden', 'true')
            ->setFocusable(false);

        $style->apply($this->root);
        $this->css = new CssAnimation($speed, $style);
    }

    public function cubeWireframe(): Document
    {
        $edges = [
            [0, 1], [1, 2], [2, 3], [3, 0],
            [4, 5], [5, 6], [6, 7], [7, 4],
            [0, 4], [1, 5], [2, 6], [3, 7],
        ];

        foreach ($edges as $index => [$start, $end]) {
            $line = (new LineElement())
                ->setX2(1)
                ->setStroke($index < 8 ? 'currentColor' : 'var(--loader-accent,currentColor)')
                ->setStrokeWidth($this->style->weight(1.84))
                ->setStrokeLinecap('round')
                ->setAttribute('vector-effect', 'non-scaling-stroke');

            $group = new GroupElement();
            $group->appendChild($line);
            $this->root->appendChild($group);
            $this->cubeEdgeMotion($group, $start, $end);
        }

        return $this->document();
    }

    public function audioEqualizer(): Document
    {
        $columns = 5;
        $rows = 5;
        $gapRatio = null === $this->style->gap ? 0.4245 : 0.08 + 1.3 * $this->style->gap;
        $cell = 21 / ($columns + ($columns - 1) * $gapRatio);
        $pitch = $cell * (1 + $gapRatio);
        $size = min($pitch, $this->style->weight($cell));
        $offset = 1.5 + ($cell - $size) / 2;

        for ($column = 0; $column < $columns; ++$column) {
            $amplitude = 0.7 * (0.65 + 0.35 * sin($column * 1.7 + 1));
            $peak = (int) round(2 + 3 * $amplitude);
            $delay = -(1 - $column * 0.7 * 0.8 / $columns);
            for ($row = 0; $row < $rows; ++$row) {
                $color = sprintf('var(--loader-palette-%d,var(--loader-color,currentColor))', $column);
                $rect = (new RectElement())
                    ->setX($offset + $column * $pitch)
                    ->setY($offset + ($rows - 1 - $row) * $pitch)
                    ->setWidth($size)
                    ->setHeight($size)
                    ->setRx(0.38 * $size)
                    ->setFill($color);

                if ($row >= $peak) {
                    $this->root->appendChild($rect->setOpacity(0.16));
                } elseif (0 === $row) {
                    $this->root->appendChild($rect);
                } else {
                    $group = new GroupElement();
                    $group->appendChild($rect);
                    $this->root->appendChild($group);
                    $threshold = max(0.08, $row / $peak * 0.45);
                    $this->equalizerMotion($group, $threshold, $delay);
                }
            }
        }

        return $this->document();
    }

    private function cubeEdgeMotion(GroupElement $target, int $start, int $end): void
    {
        $frames = [];
        $shifts = [];
        $rotations = [];
        $scales = [];
        $previousAngle = null;
        for ($step = 0; $step <= 16; ++$step) {
            $phase = $step / 16;
            [$x, $y] = self::vertex($start, $phase);
            [$endX, $endY] = self::vertex($end, $phase);
            $dx = $endX - $x;
            $dy = $endY - $y;
            $angle = rad2deg(atan2($dy, $dx));
            if (null !== $previousAngle) {
                $angle += 360 * round(($previousAngle - $angle) / 360);
            }
            $previousAngle = $angle;
            $length = CssAnimation::number(hypot($dx, $dy));
            $x = CssAnimation::number($x);
            $y = CssAnimation::number($y);
            $degrees = CssAnimation::number($angle);

            $shifts[] = $x.' '.$y;
            $rotations[] = $degrees;
            $scales[] = $length.' 1';
            $frames[CssAnimation::number($phase * 100).'%'] = sprintf(
                'transform:translate(%spx,%spx) rotate(%sdeg) scaleX(%s)',
                $x,
                $y,
                $degrees,
                $length,
            );
        }

        $target->setAttribute('transform', sprintf('translate(%s) rotate(%s) scale(%s)', $shifts[0], $rotations[0], $scales[0]));
        if (AnimationMode::Css === $this->mode) {
            $this->css->animate($target, $frames, 2.6, 'linear', transformBox: 'view-box', origin: '0 0');
        } elseif (AnimationMode::Smil === $this->mode) {
            foreach (['translate' => $shifts, 'rotate' => $rotations, 'scale' => $scales] as $type => $values) {
                $track = (new AnimateTransformElement())
                    ->setAttributeName('transform')
                    ->setType($type)
                    ->setAttribute('values', implode(';', $values))
                    ->setAttribute('calcMode', 'linear')
                    ->setDur($this->css->seconds(2.6))
                    ->setRepeatCount('indefinite');
                if ('translate' !== $type) {
                    $track->setAdditive('sum');
                }
                $target->appendChild($track);
            }
        }
    }

    /** @return array{float, float} */
    private static function vertex(int $vertex, float $phase): array
    {
        $half = (21 - 1.84) / 2;
        $radiusX = $half * 0.88;
        $radiusY = $half * (0.24 + 0.24 * 0.7);
        $halfHeight = $half - $radiusY;
        $angle = M_PI_2 * ($phase + $vertex % 4) + M_PI_4;

        return [
            12 + $radiusX * cos($angle),
            12 + ($vertex < 4 ? -$halfHeight : $halfHeight) + $radiusY * sin($angle),
        ];
    }

    private function equalizerMotion(GroupElement $target, float $threshold, float $delay): void
    {
        $end = 0.95 - $threshold;

        if (AnimationMode::Css === $this->mode) {
            $plateau = CssAnimation::number(100 * $threshold).'%,'.CssAnimation::number(100 * $end).'%';
            $this->css->animate($target, [
                '0%,100%' => 'opacity:0.16',
                $plateau => 'opacity:1',
            ], 1, 'steps(2,end)', $delay);
        } elseif (AnimationMode::Smil === $this->mode) {
            $times = [0, $threshold / 2, $threshold, $end, ($end + 1) / 2, 1];
            $target->appendChild((new AnimateElement())
                ->setAttributeName('opacity')
                ->setCalcMode('discrete')
                ->setValues('0.16;0.58;1;1;0.58;0.16')
                ->setAttribute('keyTimes', implode(';', $times))
                ->setBegin($this->css->seconds($delay * (($this->style->stagger ?? 0.7) / 0.7)))
                ->setDur($this->css->seconds(1))
                ->setRepeatCount('indefinite'));
        }
    }

    private function document(): Document
    {
        $this->css->attachTo($this->root);

        return (new Document($this->root))->setOmitXmlDeclaration(true);
    }
}

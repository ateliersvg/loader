<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Internal;

use Atelier\Svg\Document;
use Atelier\Svg\Element\AbstractElement;
use Atelier\Svg\Element\PathElement;
use Atelier\Svg\Element\Shape\LineElement;
use Atelier\Svg\Element\Shape\RectElement;
use Atelier\Svg\Element\Structural\GroupElement;
use Atelier\Svg\Element\StyleElement;
use Atelier\Svg\Element\SvgElement;
use Atelier\Svg\Loader\AnimationMode;
use Atelier\Svg\Loader\Mechanical;
use Atelier\Svg\Loader\Progress;
use Atelier\Svg\Loader\Signal;
use Atelier\Svg\Loader\Spinner;
use Atelier\Svg\Loader\Style;
use Atelier\Svg\Loader\Trace;
use Atelier\Svg\Path\Data;
use Atelier\Svg\Path\PathBuilder;

/** @internal */
final class CatalogRenderer
{
    private const float PROGRESS_DURATION = 0.35;
    private const float PROGRESS_THICKNESS = 2.25;

    private readonly SvgElement $root;
    private readonly Document $document;
    private readonly CssAnimation $animation;

    public function __construct(private readonly float $speed = 1.0, private readonly Style $style = new Style())
    {
        $this->root = new SvgElement();
        $this->root
            ->setAttribute('xmlns', 'http://www.w3.org/2000/svg')
            ->setAttribute('viewBox', '0 0 24 24')
            ->setAttribute('width', '1em')
            ->setAttribute('height', '1em');

        $this->document = (new Document($this->root))->setOmitXmlDeclaration(true);
        $this->animation = new CssAnimation($speed, $style);
    }

    public function animated(Spinner|Signal|Trace|Mechanical $design, AnimationMode $mode = AnimationMode::Css): Document
    {
        if (Spinner::Ring === $design) {
            return $this->ring();
        }

        if (Signal::AudioEqualizer === $design) {
            return (new DualFormatRenderer($mode, $this->speed, $this->style))->audioEqualizer();
        }

        if (Mechanical::CubeWireframe === $design) {
            return (new DualFormatRenderer($mode, $this->speed, $this->style))->cubeWireframe();
        }

        $this->root->setFocusable(false)->setAttribute('aria-hidden', 'true');
        $this->style->apply($this->root);
        match ($design) {
            Spinner::ElasticRing => $this->elasticRing(),
            Spinner::RadialTicks => $this->radialTicks(),
            Spinner::ConcentricArcs => $this->concentricArcs(),
            Signal::WaveBars => $this->waveBars(),
            Signal::MorseSignal => $this->morseSignal(),
            Signal::BarcodeScan => $this->barcodeScan(),
            Mechanical::CornerChase => $this->cornerChase(),
            Mechanical::Metronome => $this->metronome(),
            Mechanical::NestedSquares => $this->nestedSquares(),
            Trace::InfinityLoop, Trace::Lissajous, Trace::TrefoilKnot, Trace::RoseCurve => $this->tracePath($design),
        };
        $this->animation->attachTo($this->root);

        return $this->document;
    }

    public function progress(Progress $style, ?float $value = null, string $label = 'Progress', float $from = 0.0): Document
    {
        $this->root->setFocusable(false);
        if (null === $value) {
            $this->root->setAttribute('aria-hidden', 'true');
        } else {
            $this->root
                ->setAriaRole('progressbar')
                ->setAriaLabel($label)
                ->setAttribute('aria-valuemin', 0)
                ->setAttribute('aria-valuemax', 100)
                ->setAttribute('aria-valuenow', $value * 100);
        }

        if (Progress::Bar === $style || Progress::Segments === $style) {
            $this->root->setAttribute('viewBox', '0 0 96 12')->setAttribute('width', '8em');
        }

        $this->style->apply($this->root, Progress::Bar === $style || Progress::Segments === $style ? 8 : 1);
        if (Progress::Segments === $style) {
            $this->segments($value, $from);
        } else {
            $geometry = match ($style) {
                Progress::Ring => fn (): AbstractElement => $this->document->circle(12, 12, 9.5)->setRotation(-90, 12, 12),
                Progress::Bar => fn (): AbstractElement => $this->line(2, 6, 94, 6),
                Progress::Polygon => fn (): AbstractElement => $this->path(PathBuilder::startAt(12, 2.5)
                    ->lineTo(21.5, 12)->lineTo(12, 21.5)->lineTo(2.5, 12)->closePath()->toData()),
            };
            $track = $geometry();
            $this->stroke($track, self::PROGRESS_THICKNESS);
            $track->setOpacity(0.18)->setStrokeLinecap('butt');

            if (null === $value) {
                $this->progressLoop($style, Progress::Bar === $style ? $this->line(2, 6, 30, 6) : $geometry());
            } else {
                $this->progressStroke($geometry, $value, $from);
            }
        }

        $this->animation->attachTo($this->root);

        return $this->document;
    }

    /** @param \Closure(): AbstractElement $geometry */
    private function progressStroke(\Closure $geometry, float $value, float $from): void
    {
        if (0.0 === max($value, $from)) {
            return;
        }

        $fill = $geometry();
        $this->stroke($fill, self::PROGRESS_THICKNESS);
        $fill->setStrokeLinecap('butt')->setAttribute('pathLength', 1)->setStrokeDasharray($value.' 1');

        if ($value !== $from) {
            $this->animation->animate($fill, [
                'from' => 'stroke-dasharray:'.$from.' 1',
                'to' => 'stroke-dasharray:'.$value.' 1',
            ], self::PROGRESS_DURATION, 'linear', repeat: false);
        }
    }

    private function progressLoop(Progress $style, AbstractElement $fill): void
    {
        $this->stroke($fill, self::PROGRESS_THICKNESS);
        if (Progress::Bar === $style) {
            $this->animation->animate($fill, [
                '0%' => 'transform:translateX(0);opacity:0',
                '18%,82%' => 'opacity:1',
                '100%' => 'transform:translateX(64px);opacity:0',
            ], 1.3, 'linear');

            return;
        }

        $dash = Progress::Ring === $style ? '0.28 0.22' : '0.28 0.72';
        $fill->setAttribute('pathLength', 1)->setStrokeDasharray($dash);
        $this->animation->animate($fill, [
            'from' => 'stroke-dashoffset:0',
            'to' => 'stroke-dashoffset:-1',
        ], 1.4, 'linear');
    }

    private function segments(?float $value, float $from): void
    {
        $height = $this->style->weight(self::PROGRESS_THICKNESS);
        $y = 6 - $height / 2;
        $gap = null === $this->style->gap ? 3 : 1 + 6 * $this->style->gap;
        $length = (92 - 4 * $gap) / 5;
        for ($i = 0; $i < 5; ++$i) {
            $x = 2.0 + $i * ($length + $gap);
            $track = $this->document->rect($x, $y, $length, $height)->setFill('currentColor')->setOpacity(0.18);
            if (null === $value) {
                if (0 === $i) {
                    $track->setOpacity(1);
                }
                $this->animation->animate($track, [
                    '0%,100%' => 'opacity:1',
                    '35%,65%' => 'opacity:0.18',
                ], 1.25, 'linear', -0.25 * $i);

                continue;
            }

            $width = $length * max(0.0, min(1.0, $value * 5 - $i));
            $initial = $length * max(0.0, min(1.0, $from * 5 - $i));
            if (0.0 === max($initial, $width)) {
                continue;
            }

            $fill = $this->document->rect($x, $y, $width, $height)->setFill('currentColor');
            if ($width === $initial) {
                continue;
            }

            $delta = $value - $from;
            $enter = (($i / 5) - $from) / $delta;
            $exit = ((($i + 1) / 5) - $from) / $delta;
            $frames = ['from' => 'width:'.$initial.'px'];
            foreach ([[$enter, 0], [$exit, $length]] as [$time, $boundaryWidth]) {
                if ($time > 0 && $time < 1) {
                    $frames[CssAnimation::number(100 * $time).'%'] = 'width:'.$boundaryWidth.'px';
                }
            }
            $frames['to'] = 'width:'.$width.'px';
            $this->animation->animate($fill, $frames, self::PROGRESS_DURATION, 'linear', repeat: false);
        }
    }

    private function ring(): Document
    {
        $style = $this->style;
        $duration = $this->animation->seconds(0.85);
        $root = $this->root;
        $easing = $style->easing('linear');
        $class = 'atelier-loader-ring-arc';
        if (1.0 !== $this->speed) {
            $class .= '-'.str_replace('.', '-', $duration);
        }

        if (null !== $style->linearity) {
            $class .= '-'.str_replace('.', '-', CssAnimation::number($style->linearity));
        }

        $root->setAttribute('width', 24);
        $root->setAttribute('height', 24);
        $root->setAttribute('aria-hidden', 'true')->setFocusable(false);
        $style->apply($root);

        $document = $this->document;

        $root->appendChild((new StyleElement())->setContent(<<<CSS
            @media (prefers-reduced-motion: no-preference) {
                .{$class} {
                    transform-origin: 12px 12px;
                    animation: atelier-loader-ring-spin {$duration} {$easing} infinite;
                }
            }

            @keyframes atelier-loader-ring-spin {
                to { transform: rotate(360deg); }
            }
            CSS
        ));

        $width = $style->weight(2.5);
        $radius = 12 - $width / 2;
        $stroke = [
            'fill' => 'none',
            'stroke' => 'currentColor',
            'stroke-width' => $width,
        ];

        $document->circle(12, 12, $radius, $stroke + ['stroke-opacity' => 0.18]);
        $document->circle(12, 12, $radius, $stroke + [
            'class' => $class,
            'pathLength' => 1,
            'stroke-dasharray' => null === $style->gap ? '0.72 0.28' : (0.9 - 0.6 * $style->gap).' '.(0.1 + 0.6 * $style->gap),
            'stroke-linecap' => 'round',
        ]);

        return $document;
    }

    private function elasticRing(): void
    {
        $arc = $this->document->circle(12, 12, 9.5)
            ->setAttribute('pathLength', 1)
            ->setStrokeDasharray('0.45 0.55');
        $this->stroke($arc, 2.25);
        $this->animation->animate($arc, [
            '0%' => 'stroke-dasharray:0.14 0.86;transform:rotate(0deg)',
            '50%' => 'stroke-dasharray:0.72 0.28;transform:rotate(140deg)',
            '100%' => 'stroke-dasharray:0.14 0.86;transform:rotate(360deg)',
        ], 1.45, 'ease-in-out', transformBox: 'view-box');
    }

    private function concentricArcs(): void
    {
        $pitch = null === $this->style->gap ? 3.5 : 2.5 + 1.5 * $this->style->gap;
        foreach ([9.5, 9.5 - $pitch, 9.5 - 2 * $pitch] as $i => $radius) {
            $arc = $this->document->circle(12, 12, $radius)
                ->setAttribute('pathLength', 1)
                ->setStrokeDasharray('0.52 0.48')
                ->setRotation(60 * $i, 12, 12);
            $this->stroke($arc, 1.65);
            $start = 60 * $i;
            $end = $start + (0 === $i % 2 ? 360 : -360);
            $this->animation->animate($arc, [
                'from' => 'transform:rotate('.$start.'deg)',
                'to' => 'transform:rotate('.$end.'deg)',
            ], 0.95 + 0.25 * $i, 'linear', transformBox: 'view-box');
        }
    }

    private function radialTicks(): void
    {
        $inner = null === $this->style->gap ? 6 : 4 + 4 * $this->style->gap;
        for ($i = 0; $i < 12; ++$i) {
            $angle = 2 * M_PI * $i / 12;
            $x = sin($angle);
            $y = -cos($angle);
            $tick = $this->line(12 + $inner * $x, 12 + $inner * $y, 12 + 9.8 * $x, 12 + 9.8 * $y);
            $this->stroke($tick, 1.6);
            $tick->setOpacity(1 - 0.7 * $i / 12);
            $this->animation->animate($tick, ['0%' => 'opacity:1', '100%' => 'opacity:0.2'], 1.2, 'linear', -0.1 * $i);
        }
    }

    private function tracePath(Trace $trace): void
    {
        $builder = PathBuilder::new();
        $period = Trace::RoseCurve === $trace ? M_PI : 2 * M_PI;
        for ($i = 0; $i < 120; ++$i) {
            $t = $period * $i / 120;
            [$x, $y] = match ($trace) {
                Trace::InfinityLoop => [9 * sin($t), 5 * sin(2 * $t)],
                Trace::Lissajous => [9 * cos(2 * $t), 7 * sin(3 * $t)],
                Trace::TrefoilKnot => [3 * (sin($t) + 2 * sin(2 * $t)), 3 * (cos($t) - 2 * cos(2 * $t))],
                Trace::RoseCurve => [9 * cos(3 * $t) * cos($t), 9 * cos(3 * $t) * sin($t)],
            };
            if (0 === $i) {
                $builder->moveTo(12 + $x, 12 + $y);
            } else {
                $builder->lineTo(12 + $x, 12 + $y);
            }
        }
        $data = $builder->closePath()->toData();

        $track = $this->path($data);
        $this->stroke($track, 1.75);
        $track->setOpacity(0.18);

        $path = $this->path($data)->setAttribute('pathLength', 1)->setStrokeDasharray(null === $this->style->gap ? '0.27 0.73' : (0.65 - 0.55 * $this->style->gap).' '.(0.35 + 0.55 * $this->style->gap));
        $this->stroke($path, 1.75);
        $this->animation->animate($path, ['from' => 'stroke-dashoffset:0', 'to' => 'stroke-dashoffset:-1'], 1.85, 'linear');
    }

    private function waveBars(): void
    {
        $width = $this->style->weight(2);
        $pitch = null === $this->style->gap ? 4 : $width + 0.5 + (4.5 - $width) * $this->style->gap;
        for ($i = 0; $i < 5; ++$i) {
            $bar = $this->document->rect(12 + ($i - 2) * $pitch - $width / 2, 4, $width, 16)->setRx(1)->setFill('currentColor');
            $height = 0.4 + 0.13 * $i;
            $bar->setAttribute('transform', sprintf('translate(0 %s) scale(1 %s)', 12 * (1 - $height), $height));
            $this->animation->animate($bar, [
                '0%,100%' => 'transform:scaleY(0.28)',
                '50%' => 'transform:scaleY(1)',
            ], 1.15, 'ease-in-out', -0.13 * $i);
        }
    }

    private function morseSignal(): void
    {
        $gap = null === $this->style->gap ? 2 : 0.5 + 3 * $this->style->gap;
        $cursor = 6 - 1.5 * $gap;
        $height = $this->style->weight(3);
        foreach ([2, 6, 2, 2] as $i => $width) {
            $mark = $this->document->rect($cursor, 12 - $height / 2, $width, $height)->setRx(1)->setFill('currentColor');
            $this->animation->animate($mark, [
                '0%,70%,100%' => 'opacity:0.25',
                '18%,42%' => 'opacity:1',
            ], 1.45, 'ease-in-out', -0.28 * $i);
            $cursor += $width + $gap;
        }
    }

    private function barcodeScan(): void
    {
        $widths = [1.3, 0.8, 2, 1.0, 1.5, 0.7, 1.7, 1.2];
        $gap = null === $this->style->gap ? 1.1 : 0.25 + 1.75 * $this->style->gap;
        $scale = null === $this->style->gap ? 1 : (17.9 - 7 * $gap) / array_sum($widths);
        $cursor = 3.0;
        foreach ($widths as $width) {
            $width *= $scale;
            $this->document->rect($cursor, 6, $width, 12)->setFill('currentColor')->setOpacity(0.35);
            $cursor += $width + $gap;
        }
        $beam = $this->line(3, 4, 3, 20);
        $this->stroke($beam, 1.25);
        $beam->setStroke('var(--loader-accent,currentColor)');
        $this->animation->animate($beam, [
            '0%,100%' => 'transform:translateX(0)',
            '50%' => 'transform:translateX(18px)',
        ], 1.4, 'ease-in-out');
    }

    private function cornerChase(): void
    {
        $frames = [
            '0%,14%,100%' => 'transform:translate(0,0)',
            '25%,39%' => 'transform:translate(12px,0)',
            '50%,64%' => 'transform:translate(12px,12px)',
            '75%,89%' => 'transform:translate(0,12px)',
        ];

        $side = null === $this->style->gap ? 9 : 11 - 5 * $this->style->gap;
        $side = min(11, $this->style->weight($side));
        for ($i = 0; $i < 2; ++$i) {
            $block = $this->document->rect(6 - $side / 2, 6 - $side / 2, $side, $side)->setRx(3.5)->setFill('currentColor');
            if ($i > 0) {
                $block->setAttribute('transform', 'translate(12 0)')->setFill('var(--loader-accent,currentColor)')->setOpacity(0.55);
            }
            $this->animation->animate($block, $frames, 1.8, 'ease-in-out', -0.41 * $i);
        }
    }

    private function metronome(): void
    {
        $body = $this->path(PathBuilder::startAt(4.85, 22.5)
            ->lineTo(9.5, 2.5)->lineTo(14.5, 2.5)->lineTo(19.15, 22.5)->closePath()->toData());
        $this->stroke($body, 1.5);
        $body->setOpacity(0.24)->setStrokeLinejoin('round');

        $arm = (new LineElement())->setX1(12)->setY1(22.5)->setX2(12)->setY2(4);
        $this->stroke($arm, 1.75);
        $weight = (new RectElement())->setX(9.8)->setY(11)->setWidth(4.4)->setHeight(2.6)
            ->setRx(0.65)->setFill('var(--loader-accent,currentColor)');
        $group = new GroupElement();
        $group->appendChild($arm)->appendChild($weight);
        $this->root->appendChild($group);
        $this->animation->animate($group, [
            '0%,100%' => 'transform:rotate(-32deg)',
            '50%' => 'transform:rotate(32deg)',
        ], 1.2, 'ease-in-out', transformBox: 'view-box', origin: '12px 22.5px');
    }

    private function nestedSquares(): void
    {
        $pitch = null === $this->style->gap ? 4.8 : 3.5 + 3 * $this->style->gap;
        foreach ([15.6, 15.6 - $pitch, 15.6 - 2 * $pitch] as $i => $side) {
            $inset = (24 - $side) / 2;
            $square = $this->document->rect($inset, $inset, $side, $side)->setRx(0.12 * $side);
            $this->stroke($square, 1.5);
            $this->animation->animate($square, [
                '0%,100%' => 'transform:rotate(0deg)',
                '50%' => 'transform:rotate(140deg)',
            ], 1.8, 'ease-in-out', -0.42 * $i, transformBox: 'view-box');
        }
    }

    private function stroke(AbstractElement $element, float $width): void
    {
        $element->setFill('none')->setStroke('currentColor')->setStrokeWidth($this->style->weight($width))->setStrokeLinecap('round');
    }

    private function path(Data $data): PathElement
    {
        $path = (new PathElement())->setData($data);
        $this->root->appendChild($path);

        return $path;
    }

    private function line(float $x1, float $y1, float $x2, float $y2): LineElement
    {
        $line = (new LineElement())->setX1($x1)->setY1($y1)->setX2($x2)->setY2($y2);
        $this->root->appendChild($line);

        return $line;
    }
}

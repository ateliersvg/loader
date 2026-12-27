<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Document;
use Atelier\Svg\Loader\Internal\CatalogRenderer;
use Atelier\Svg\Loader\Internal\DotRenderer;

final class Loader
{
    public static function dots(DotLoader $loader, DotProfile $profile = new DotProfile(), Style $style = new Style()): Document
    {
        return (new DotRenderer($profile, $style))->render($loader);
    }

    public static function scalePulse(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotScalePulse);
    }

    public static function fadeWave(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotFadeWave);
    }

    public static function caterpillar(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotCaterpillar);
    }

    public static function pulseTrain(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotPulseTrain);
    }

    public static function leapfrog(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotLeapfrog);
    }

    public static function weaveShuttle(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotWeaveShuttle);
    }

    public static function accordion(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotAccordion);
    }

    public static function cascadeDrop(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotCascadeDrop);
    }

    public static function orbitPulse(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotOrbitPulse);
    }

    public static function chaseRing(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotChaseRing);
    }

    public static function starburst(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotStarburst);
    }

    public static function crossWeave(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotCrossWeave);
    }

    public static function polygonMorph(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotPolygonMorph);
    }

    public static function vertexRelay(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotVertexRelay);
    }

    public static function sineRibbon(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotSineRibbon);
    }

    public static function lemniscate(): DotAnimation
    {
        return new DotAnimation(DotLoader::DotLemniscate);
    }

    public static function spinner(Spinner $spinner, float $speed = 1.0, Style $style = new Style()): Document
    {
        return (new CatalogRenderer($speed, $style))->animated($spinner);
    }

    public static function trace(Trace $trace, float $speed = 1.0, Style $style = new Style()): Document
    {
        return (new CatalogRenderer($speed, $style))->animated($trace);
    }

    public static function signal(Signal $signal, float $speed = 1.0, Style $style = new Style()): Document
    {
        return (new CatalogRenderer($speed, $style))->animated($signal);
    }

    public static function mechanical(Mechanical $design, float $speed = 1.0, Style $style = new Style()): Document
    {
        return (new CatalogRenderer($speed, $style))->animated($design);
    }

    public static function progress(
        Progress $style,
        ?float $value = null,
        string $label = 'Progress',
        ?float $from = 0.0,
        float $speed = 1.0,
        Style $appearance = new Style(),
    ): Document {
        $animation = (new ProgressAnimation($style))
            ->speed($speed)
            ->style($appearance);
        if (null !== $value) {
            $animation = $animation->value($value, $label, $from);
        }

        return $animation->document();
    }

    public static function ring(float $speed = 1.0, Style $style = new Style()): PresetAnimation
    {
        return new PresetAnimation(Spinner::Ring, $speed, $style);
    }

    public static function elasticRing(): PresetAnimation
    {
        return new PresetAnimation(Spinner::ElasticRing);
    }

    public static function radialTicks(): PresetAnimation
    {
        return new PresetAnimation(Spinner::RadialTicks);
    }

    public static function concentricArcs(): PresetAnimation
    {
        return new PresetAnimation(Spinner::ConcentricArcs);
    }

    public static function infinityLoop(): PresetAnimation
    {
        return new PresetAnimation(Trace::InfinityLoop);
    }

    public static function lissajous(): PresetAnimation
    {
        return new PresetAnimation(Trace::Lissajous);
    }

    public static function trefoilKnot(): PresetAnimation
    {
        return new PresetAnimation(Trace::TrefoilKnot);
    }

    public static function roseCurve(): PresetAnimation
    {
        return new PresetAnimation(Trace::RoseCurve);
    }

    public static function waveBars(): PresetAnimation
    {
        return new PresetAnimation(Signal::WaveBars);
    }

    public static function audioEqualizer(AnimationMode $mode = AnimationMode::Css, float $speed = 1.0, Style $style = new Style()): PresetAnimation
    {
        return new PresetAnimation(Signal::AudioEqualizer, $speed, $style, $mode);
    }

    public static function morseSignal(): PresetAnimation
    {
        return new PresetAnimation(Signal::MorseSignal);
    }

    public static function barcodeScan(): PresetAnimation
    {
        return new PresetAnimation(Signal::BarcodeScan);
    }

    public static function cubeWireframe(AnimationMode $mode = AnimationMode::Css, float $speed = 1.0, Style $style = new Style()): PresetAnimation
    {
        return new PresetAnimation(Mechanical::CubeWireframe, $speed, $style, $mode);
    }

    public static function cornerChase(): PresetAnimation
    {
        return new PresetAnimation(Mechanical::CornerChase);
    }

    public static function metronome(): PresetAnimation
    {
        return new PresetAnimation(Mechanical::Metronome);
    }

    public static function nestedSquares(): PresetAnimation
    {
        return new PresetAnimation(Mechanical::NestedSquares);
    }

    public static function progressRing(): ProgressAnimation
    {
        return new ProgressAnimation(Progress::Ring);
    }

    public static function progressBar(): ProgressAnimation
    {
        return new ProgressAnimation(Progress::Bar);
    }

    public static function progressSegments(): ProgressAnimation
    {
        return new ProgressAnimation(Progress::Segments);
    }

    public static function progressPolygon(): ProgressAnimation
    {
        return new ProgressAnimation(Progress::Polygon);
    }
}

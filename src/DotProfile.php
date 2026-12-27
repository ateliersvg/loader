<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\CssAnimation;

final readonly class DotProfile
{
    public function __construct(
        public float $thickness = 0.50,
        public float $gap = 0.45,
        public float $roundness = 1.0,
        public float $density = 0.50,
        public float $speed = 1.0,
        public float $linearity = 0.45,
        public float $amplitude = 0.70,
        public float $stagger = 0.70,
        public float $dimOpacity = 0.20,
    ) {
        foreach ([
            'thickness' => $thickness,
            'gap' => $gap,
            'roundness' => $roundness,
            'density' => $density,
            'linearity' => $linearity,
            'amplitude' => $amplitude,
            'stagger' => $stagger,
            'dimOpacity' => $dimOpacity,
        ] as $name => $value) {
            if (!is_finite($value) || $value < 0 || $value > 1) {
                throw new InvalidArgumentException(sprintf('%s must be between 0 and 1.', $name));
            }
        }

        CssAnimation::validateSpeed($speed);
    }
}

<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Document;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\DotRenderer;

final class DotAnimation extends Animation
{
    /** @var array<int, string> */
    private array $colors = [];

    public function __construct(
        private readonly DotLoader $loader,
        private DotProfile $profile = new DotProfile(),
        Style $style = new Style(),
    ) {
        parent::__construct($style, $profile->speed);
    }

    public function dots(int $count): self
    {
        if ($count < 3 || $count > 5) {
            throw new InvalidArgumentException('Dots must be 3, 4 or 5.');
        }

        return $this->with(density: ($count - 3) / 2);
    }

    public function dotColor(int $index, string $color): self
    {
        if ($index < 0 || $index > 4) {
            throw new InvalidArgumentException('Dot index must be between 0 and 4.');
        }
        if ('' === trim($color) || false !== strpbrk($color, ';{}')) {
            throw new InvalidArgumentException('Expected a single CSS color.');
        }

        $copy = clone $this;
        $copy->colors[$index] = $color;

        return $copy;
    }

    public function taper(float $value): self
    {
        if (!is_finite($value) || $value < 0 || $value > 1) {
            throw new InvalidArgumentException('Taper must be between 0 and 1.');
        }

        return $this->with(roundness: 1 - $value);
    }

    public function amplitude(float $value): self
    {
        return $this->with(amplitude: $value);
    }

    public function dimOpacity(float $value): self
    {
        return $this->with(dimOpacity: $value);
    }

    public function document(): Document
    {
        $document = (new DotRenderer($this->profile, $this->style, $this->speed))->render($this->loader);
        foreach ($this->colors as $index => $color) {
            $document->getRootElement()?->setStyle('--loader-palette-'.$index, $color);
        }

        return $document;
    }

    private function with(
        ?float $roundness = null,
        ?float $density = null,
        ?float $amplitude = null,
        ?float $dimOpacity = null,
    ): self {
        $copy = clone $this;
        $copy->profile = new DotProfile(
            thickness: $this->profile->thickness,
            gap: $this->profile->gap,
            roundness: $roundness ?? $this->profile->roundness,
            density: $density ?? $this->profile->density,
            speed: $this->speed,
            linearity: $this->profile->linearity,
            amplitude: $amplitude ?? $this->profile->amplitude,
            stagger: $this->profile->stagger,
            dimOpacity: $dimOpacity ?? $this->profile->dimOpacity,
        );

        return $copy;
    }
}

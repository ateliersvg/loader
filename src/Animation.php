<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Document;
use Atelier\Svg\Loader\Internal\CssAnimation;

abstract class Animation
{
    protected function __construct(protected Style $style, protected float $speed)
    {
        CssAnimation::validateSpeed($speed);
    }

    abstract public function document(): Document;

    public function svg(): string
    {
        return $this->document()->toString();
    }

    public function toString(): string
    {
        return $this->svg();
    }

    public function speed(float $multiplier): static
    {
        CssAnimation::validateSpeed($multiplier);
        $copy = clone $this;
        $copy->speed = $multiplier;

        return $copy;
    }

    public function style(Style $style): static
    {
        $copy = clone $this;
        $copy->style = $style;

        return $copy;
    }

    public function color(string $color): static
    {
        return $this->withStyle(color: $color);
    }

    public function opacity(float $opacity): static
    {
        return $this->withStyle(opacity: $opacity);
    }

    public function size(int $size): static
    {
        return $this->withStyle(size: $size);
    }

    public function thickness(float $value): static
    {
        return $this->withStyle(thickness: $value);
    }

    public function gap(float $value): static
    {
        return $this->withStyle(gap: $value);
    }

    public function linearity(float $value): static
    {
        return $this->withStyle(linearity: $value);
    }

    public function stagger(float $value): static
    {
        return $this->withStyle(stagger: $value);
    }

    private function withStyle(
        ?string $color = null,
        ?float $opacity = null,
        ?int $size = null,
        ?float $thickness = null,
        ?float $gap = null,
        ?float $linearity = null,
        ?float $stagger = null,
    ): static {
        return $this->style(new Style(
            color: $color ?? $this->style->color,
            opacity: $opacity ?? $this->style->opacity,
            size: $size ?? $this->style->size,
            thickness: $thickness ?? $this->style->thickness,
            gap: $gap ?? $this->style->gap,
            linearity: $linearity ?? $this->style->linearity,
            stagger: $stagger ?? $this->style->stagger,
        ));
    }
}

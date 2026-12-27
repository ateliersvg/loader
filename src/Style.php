<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Element\SvgElement;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\CssAnimation;

/** Shared settings. An omitted value keeps the design's own proportions and timing. */
final readonly class Style
{
    public function __construct(
        public ?string $color = null,
        public ?float $opacity = null,
        public ?int $size = null,
        public ?float $thickness = null,
        public ?float $gap = null,
        public ?float $linearity = null,
        public ?float $stagger = null,
    ) {
        if (null !== $color && '' === trim($color)) {
            throw new InvalidArgumentException('Color cannot be empty.');
        }
        if (null !== $size && $size < 1) {
            throw new InvalidArgumentException('Size must be positive.');
        }
        foreach (['opacity' => $opacity, 'thickness' => $thickness, 'gap' => $gap, 'linearity' => $linearity, 'stagger' => $stagger] as $name => $value) {
            if (null !== $value && (!is_finite($value) || $value < 0 || $value > 1)) {
                throw new InvalidArgumentException(sprintf('%s must be between 0 and 1.', $name));
            }
        }
    }

    /** @internal */
    public function apply(SvgElement $root, int $aspect = 1): void
    {
        if (null !== $this->color) {
            $root->setAttribute('color', $this->color);
        }
        if (null !== $this->opacity) {
            $root->setOpacity($this->opacity);
        }
        if (null !== $this->size) {
            $root->setAttribute('width', $this->size * $aspect)->setAttribute('height', $this->size);
        }
    }

    /** @internal */
    public function weight(float $base): float
    {
        return $base * (0.5 + ($this->thickness ?? 0.5));
    }

    /** @internal */
    public function easing(string $default, ?float $fallback = null): string
    {
        $linearity = $this->linearity ?? $fallback;
        if (null === $linearity) {
            return $default;
        }
        if ($linearity >= 0.999) {
            return 'linear';
        }

        $handle = (1 - $linearity) * 0.85;

        return sprintf('cubic-bezier(%s,0,%s,1)', CssAnimation::number($handle), CssAnimation::number(1 - $handle));
    }
}

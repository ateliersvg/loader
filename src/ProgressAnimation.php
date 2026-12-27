<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Document;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Internal\CatalogRenderer;

final class ProgressAnimation extends Animation
{
    private ?float $value = null;
    private string $label = 'Progress';
    private float $from = 0.0;

    public function __construct(private readonly Progress $design)
    {
        parent::__construct(new Style(), 1.0);
    }

    public function value(float $value, string $label = 'Progress', ?float $from = 0.0): self
    {
        foreach ([$value, $from] as $fraction) {
            if (null !== $fraction && (!is_finite($fraction) || $fraction < 0 || $fraction > 1)) {
                throw new InvalidArgumentException('Progress values must be between 0 and 1.');
            }
        }

        if ('' === trim($label)) {
            throw new InvalidArgumentException('Progress requires an accessible label.');
        }

        $copy = clone $this;
        $copy->value = $value;
        $copy->label = $label;
        $copy->from = $from ?? $value;

        return $copy;
    }

    public function document(): Document
    {
        return (new CatalogRenderer($this->speed, $this->style))
            ->progress($this->design, $this->value, $this->label, $this->from);
    }
}

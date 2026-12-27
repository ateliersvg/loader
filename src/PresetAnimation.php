<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader;

use Atelier\Svg\Document;
use Atelier\Svg\Loader\Internal\CatalogRenderer;

final class PresetAnimation extends Animation
{
    /** @internal Use the named factories on Loader. */
    public function __construct(
        private readonly Spinner|Trace|Signal|Mechanical $design,
        float $speed = 1.0,
        Style $style = new Style(),
        private readonly AnimationMode $mode = AnimationMode::Css,
    ) {
        parent::__construct($style, $speed);
    }

    public function document(): Document
    {
        return (new CatalogRenderer($this->speed, $this->style))->animated($this->design, $this->mode);
    }
}

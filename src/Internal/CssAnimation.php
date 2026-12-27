<?php

declare(strict_types=1);

namespace Atelier\Svg\Loader\Internal;

use Atelier\Svg\Element\AbstractElement;
use Atelier\Svg\Element\StyleElement;
use Atelier\Svg\Element\SvgElement;
use Atelier\Svg\Loader\Exception\InvalidArgumentException;
use Atelier\Svg\Loader\Style;

/** @internal */
final class CssAnimation
{
    /** @var array<string, string> */
    private array $keyframes = [];

    /** @var array<string, string> */
    private array $rules = [];

    public function __construct(private readonly float $speed = 1.0, private readonly Style $style = new Style())
    {
        self::validateSpeed($speed);
    }

    public static function validateSpeed(float $speed): void
    {
        if (!is_finite($speed) || $speed < 0.25 || $speed > 2.5) {
            throw new InvalidArgumentException('Speed must be between 0.25 and 2.5.');
        }
    }

    public function seconds(float $seconds): string
    {
        return self::number($seconds / $this->speed).'s';
    }

    /** @param array<string, string> $frames */
    public function animate(
        AbstractElement $target,
        array $frames,
        float $duration,
        string $easing,
        float $delay = 0.0,
        string $transformBox = 'fill-box',
        bool $repeat = true,
        string $origin = 'center',
    ): void {
        $body = '';
        foreach ($frames as $offsets => $declarations) {
            $body .= sprintf('%s{%s}', $offsets, $declarations);
        }

        $name = 'atelier-loader-k-'.self::hash($body);
        $this->keyframes[$name] = sprintf('@keyframes %s{%s}', $name, $body);

        $transform = str_contains($body, 'transform:')
            ? sprintf('transform-box:%s;transform-origin:%s;', $transformBox, $origin)
            : '';
        $rule = $transform.sprintf(
            'animation:%s %s %s %s %s',
            $name,
            $this->seconds($duration),
            $this->style->easing($easing),
            $this->seconds($delay * (($this->style->stagger ?? 0.7) / 0.7)),
            $repeat ? 'infinite' : '1',
        );
        $class = 'atelier-loader-a-'.self::hash($rule);
        $this->rules[$class] = sprintf('.%s{%s}', $class, $rule);
        $target->addClass($class);
    }

    public function attachTo(SvgElement $root): void
    {
        if ([] === $this->rules) {
            return;
        }

        $css = implode("\n", $this->keyframes)."\n";
        $css .= "@media (prefers-reduced-motion: no-preference) {\n";
        $css .= implode("\n", $this->rules)."\n}";
        $root->appendChild((new StyleElement())->setContent($css));
    }

    public static function number(float $value): string
    {
        $result = rtrim(rtrim(sprintf('%.3F', $value), '0'), '.');

        return '-0' === $result ? '0' : $result;
    }

    private static function hash(string $value): string
    {
        return substr(hash('sha256', $value), 0, 20);
    }
}

<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag;

use VigihdevWP\MetaTag\Contracts\{FactoryRendererInterface, LinkInterface, TagAbleInterface};
use VigihdevWP\MetaTag\DTOs\{LinkDto, SeoMetaDto, TagAbleDto};

final class FactoryRenderer implements FactoryRendererInterface
{
    /**
     *
     * @param LinkDto[] $links
     * @param TagAbleDto[] $tags
     * @return void
     */
    public function __construct(
        private readonly array $links,
        private readonly array $tags
    ) {}

    public function render(): string
    {
        $htmlMetas = [];
        foreach ($this->links as $link) {
            if ($link instanceof LinkInterface) {
                $htmlMetas[] = MetaRenderer::linkRender($link);
            }
        }

        foreach ($this->tags as $tag) {
            if ($tag instanceof TagAbleInterface) {
                $htmlMetas[] = MetaRenderer::tagAbleRender($tag);
            }
        }

        return implode(PHP_EOL, $htmlMetas);
    }
}

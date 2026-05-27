<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag;

use VigihdevWP\MetaTag\Contracts\{LinkInterface, SeoMetaInterface, TagAbleInterface};
use Yiisoft\Html\Html;
use Yiisoft\Html\Tag\Link;
use Yiisoft\Html\Tag\Meta;

final class MetaRenderer
{

    public static function linkRender(LinkInterface $link): string
    {
        $content = Link::tag()
            ->rel($link->getRel())
            ->href($link->getHref());

        if (!empty($link->getType())) {
            $content = $content->type($link->getType());
        }

        return $content->render();
    }

    public static function seoMetaRender(SeoMetaInterface $seoMeta): string
    {
        $itemsHtml = [];
        $itemsHtml[] = Html::title()
            ->content($seoMeta->getTitle())
            ->render();
        $itemsHtml[] = Meta::tag()
            ->name('description')
            ->content($seoMeta->getDescription())
            ->render();
        $itemsHtml[] = Meta::tag()
            ->name('keywords')
            ->content($seoMeta->getKeyword())
            ->render();
        $itemsHtml[] = Meta::tag()
            ->name('author')
            ->content($seoMeta->getAuthor())
            ->render();

        return implode(PHP_EOL, $itemsHtml);
    }

    public static function tagAbleRender(TagAbleInterface $tagAble): string
    {
        return Meta::tag()->name($tagAble->getName())
            ->content($tagAble->getContent())
            ->render();
    }
}

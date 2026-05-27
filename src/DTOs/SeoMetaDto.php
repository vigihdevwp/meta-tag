<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag\DTOs;

use VigihdevWP\MetaTag\Contracts\SeoMetaInterface;

final class SeoMetaDto implements SeoMetaInterface
{
    public function __construct(
        private readonly string $title,
        private readonly string $description,
        private readonly string $keyword,
        private readonly string $author,
    ) {}

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getKeyword(): string
    {
        return $this->keyword;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }
}

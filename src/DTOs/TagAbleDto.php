<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag\DTOs;

use VigihdevWP\MetaTag\Contracts\TagAbleInterface;

final class TagAbleDto implements TagAbleInterface
{
    public function __construct(
        private readonly string $name,
        private readonly string $content,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getContent(): string
    {
        return $this->content;
    }
}

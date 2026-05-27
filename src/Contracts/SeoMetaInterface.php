<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag\Contracts;

interface SeoMetaInterface
{
    public function getTitle(): string;
    public function getDescription(): string;
    public function getKeyword(): string;
    public function getAuthor(): string;
}

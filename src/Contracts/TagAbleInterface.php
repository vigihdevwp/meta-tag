<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag\Contracts;

interface TagAbleInterface
{
    public function getName(): string;

    public function getContent(): string;
}

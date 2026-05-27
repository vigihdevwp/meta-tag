<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag\Contracts;

interface LinkInterface
{

    public function getRel(): string;
    public function getHref(): string;
    public function getType(): string;
}

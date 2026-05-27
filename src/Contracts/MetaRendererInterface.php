<?php

declare(strict_types=1);

namespace VigihdevWP\MetaTag\Contracts;

interface MetaRendererInterface
{
    public function render(): string;
}

<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\IdentifierMap\Contract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

interface IdentifierMapInterface
{
    /** @param class-string<ApplicationIdentifierInterface> $identifierClass */
    public function addIdentifierClass(Gs1ApplicationIdentifier $identifierCode, string $identifierClass): self;

    /** @return null|class-string<ApplicationIdentifierInterface> */
    public function getIdentifierClass(Gs1ApplicationIdentifier $identifierCode): ?string;

    public function removeIdentifierClass(Gs1ApplicationIdentifier $identifierCode): self;

    public function hasIdentifierClass(Gs1ApplicationIdentifier $identifierCode): bool;

    public function getElementCount(): int;
}

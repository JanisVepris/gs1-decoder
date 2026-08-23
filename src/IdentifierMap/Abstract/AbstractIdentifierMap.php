<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\IdentifierMap\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\IdentifierMap\DuplicateIdentifierCodeException;
use Janisvepris\Gs1Decoder\IdentifierMap\Contract\IdentifierMapInterface;

abstract class AbstractIdentifierMap implements IdentifierMapInterface
{
    /** @var array<value-of<Gs1ApplicationIdentifier>, class-string<ApplicationIdentifierInterface>> */
    protected array $map = [];

    public function addIdentifierClass(Gs1ApplicationIdentifier $identifierCode, string $identifierClass): self
    {
        if ($this->hasIdentifierClass($identifierCode)) {
            throw new DuplicateIdentifierCodeException($identifierCode->value);
        }

        $this->map[$identifierCode->value] = $identifierClass;

        return $this;
    }

    public function getIdentifierClass(Gs1ApplicationIdentifier $identifierCode): ?string
    {
        return $this->map[$identifierCode->value] ?? null;
    }

    public function removeIdentifierClass(Gs1ApplicationIdentifier $identifierCode): self
    {
        unset($this->map[$identifierCode->value]);

        return $this;
    }

    public function hasIdentifierClass(Gs1ApplicationIdentifier $identifierCode): bool
    {
        return array_key_exists($identifierCode->value, $this->map);
    }

    public function getElementCount(): int
    {
        return count($this->map);
    }
}

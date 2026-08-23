<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

abstract class SimpleIdentifier extends BaseIdentifier
{
    protected int $length;
    protected string $value;

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $this->value = $value;

        return $this;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getLength(): int
    {
        return $this->length;
    }
}

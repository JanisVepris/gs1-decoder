<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\TemperatureIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\TemperatureIdentifierException;

/**
 * A temperature, as used by the minimum and maximum temperature AIs (4330-4333). The field is N6+X1:
 * six digits carrying the temperature with one implied decimal place, followed by an optional '-'
 * marking a negative value.
 *
 * This extends BaseIdentifier rather than VariableLengthIdentifier because the value is a float, and a
 * subclass cannot narrow that class's string $value property.
 */
abstract class TemperatureIdentifier extends BaseIdentifier implements TemperatureIdentifierInterface
{
    private const DIGITS = 6;
    private const NEGATIVE_SIGN = '-';
    private const IMPLIED_DECIMAL_PLACES = 1;

    protected float $value;
    protected int $minLength = self::DIGITS;
    protected int $maxLength = self::DIGITS + 1;
    protected bool $negative;

    public function getValue(): float
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $negative = str_ends_with($value, self::NEGATIVE_SIGN);
        $digits = $negative ? substr($value, 0, -1) : $value;

        if (strlen($digits) !== self::DIGITS || !ctype_digit($digits)) {
            throw TemperatureIdentifierException::couldNotParseTemperature(
                $this->getCode()->value,
                $this->getRawValue(),
            );
        }

        $magnitude = ((float) $digits) / (10 ** self::IMPLIED_DECIMAL_PLACES);

        $this->value = $negative ? -$magnitude : $magnitude;
        $this->negative = $negative;

        return $this;
    }

    public function isNegative(): bool
    {
        if (!isset($this->negative)) {
            throw TemperatureIdentifierException::noTemperatureValue();
        }

        return $this->negative;
    }

    public function getMinLength(): int
    {
        return $this->minLength;
    }

    public function getMaxLength(): int
    {
        return $this->maxLength;
    }

    public function getLength(): int
    {
        return $this->getMaxLength();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'negative' => $this->isNegative(),
        ]);
    }
}

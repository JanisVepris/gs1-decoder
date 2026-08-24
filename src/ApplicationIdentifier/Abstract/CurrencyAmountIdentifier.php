<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CurrencyIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\CurrencyIdentifierException;

/**
 * An amount preceded by a three digit ISO 4217 currency code, as used by the amount payable AIs
 * carrying a currency (391n, 393n). The decimal point position applies to the amount only, so the
 * currency code is split off before the amount is shifted.
 */
abstract class CurrencyAmountIdentifier extends VariableLengthDecimalIdentifier implements CurrencyIdentifierInterface
{
    private const CURRENCY_CODE_LENGTH = 3;

    protected string $currencyCode;

    public function setValue(string $value): self
    {
        if (strlen($value) <= self::CURRENCY_CODE_LENGTH) {
            throw CurrencyIdentifierException::missingAmount($this->getCode()->value, $value);
        }

        parent::setValue(substr($value, self::CURRENCY_CODE_LENGTH));

        $this->currencyCode = substr($value, 0, self::CURRENCY_CODE_LENGTH);

        // the parent recorded only the amount as the raw value; keep the whole field instead
        $this->setRawValue($value);

        return $this;
    }

    public function getCurrencyCode(): string
    {
        if (!isset($this->currencyCode)) {
            throw CurrencyIdentifierException::noCurrencyCodeValue();
        }

        return $this->currencyCode;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'currencyCode' => $this->getCurrencyCode(),
        ]);
    }
}

<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

/**
 * A fourteen digit asset type followed by an optional serial number, as used by the Global Returnable
 * Asset Identifier (8003). `getValue()` returns the serial, which is an empty string when absent.
 */
abstract class AssetTypePrefixedIdentifier extends PrefixedIdentifier
{
    protected int $prefixLength = 14;
    protected bool $requiresValueAfterPrefix = false;
    protected int $minLength = 14;
    protected int $maxLength = 30;

    public function getAssetType(): string
    {
        return $this->getPrefix();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'assetType' => $this->getAssetType(),
        ]);
    }
}

<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Barcode;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class Barcode
{
    /** @var array<value-of<Gs1ApplicationIdentifier>, ApplicationIdentifierInterface> */
    private array $applicationIdentifiers = [];

    public function __construct(
        private readonly string $rawBarcode,
    ) {}

    public function getRawValue(): string
    {
        return $this->rawBarcode;
    }

    public function addIdentifier(ApplicationIdentifierInterface $applicationIdentifier): self
    {
        $this->applicationIdentifiers[$applicationIdentifier->getCode()->value] = $applicationIdentifier;

        return $this;
    }

    public function getIdentifier(Gs1ApplicationIdentifier $identifierCode): ?ApplicationIdentifierInterface
    {
        return $this->applicationIdentifiers[$identifierCode->value] ?? null;
    }

    public function hasIdentifier(Gs1ApplicationIdentifier $identifierCode): bool
    {
        return array_key_exists($identifierCode->value, $this->applicationIdentifiers);
    }

    public function getIdentifierCount(): int
    {
        return count($this->applicationIdentifiers);
    }

    /** @return ApplicationIdentifierInterface[] */
    public function getAllIdentifiers(): array
    {
        return array_values($this->applicationIdentifiers);
    }

    /**
     * @return array{
     *     'barcode': string,
     *     'identifiers': array<string, mixed>,
     * }  */
    public function toArray(): array
    {
        return [
            'barcode' => $this->rawBarcode,
            'identifiers' => array_map(
                fn (ApplicationIdentifierInterface $identifier) => $identifier->toArray(),
                $this->getAllIdentifiers(),
            ),
        ];
    }
}

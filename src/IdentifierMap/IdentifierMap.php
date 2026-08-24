<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\IdentifierMap;

use Janisvepris\Gs1Decoder\ApplicationIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\IdentifierMap\Abstract\AbstractIdentifierMap;

final class IdentifierMap extends AbstractIdentifierMap
{
    /** @param null|array<value-of<Gs1ApplicationIdentifier>, class-string<ApplicationIdentifierInterface>> $map */
    public function __construct(?array $map = null)
    {
        $this->map = $map ?? [
            Gs1ApplicationIdentifier::Sscc->value => ApplicationIdentifier\Sscc::class,
            Gs1ApplicationIdentifier::Gtin->value => ApplicationIdentifier\Gtin::class,
            Gs1ApplicationIdentifier::GtinTradeItems->value => ApplicationIdentifier\GtinTradeItems::class,
            Gs1ApplicationIdentifier::GtinMadeToOrder->value => ApplicationIdentifier\GtinMadeToOrder::class,
            Gs1ApplicationIdentifier::BatchOrLotNumber->value => ApplicationIdentifier\BatchOrLotNumber::class,

            Gs1ApplicationIdentifier::ProductionDate->value => ApplicationIdentifier\ProductionDate::class,
            Gs1ApplicationIdentifier::DueDate->value => ApplicationIdentifier\DueDate::class,
            Gs1ApplicationIdentifier::PackagingDate->value => ApplicationIdentifier\PackagingDate::class,
            Gs1ApplicationIdentifier::BestBeforeDate->value => ApplicationIdentifier\BestBeforeDate::class,
            Gs1ApplicationIdentifier::SellByDate->value => ApplicationIdentifier\SellByDate::class,
            Gs1ApplicationIdentifier::ExpirationDate->value => ApplicationIdentifier\ExpirationDate::class,

            Gs1ApplicationIdentifier::InternalProductVariant->value => ApplicationIdentifier\InternalProductVariant::class,
            Gs1ApplicationIdentifier::SerialNumber->value => ApplicationIdentifier\SerialNumber::class,
            Gs1ApplicationIdentifier::ConsumerProductVariant->value => ApplicationIdentifier\ConsumerProductVariant::class,

            Gs1ApplicationIdentifier::NetWeightKg->value => ApplicationIdentifier\NetWeightKg::class,
            Gs1ApplicationIdentifier::LengthMetres->value => ApplicationIdentifier\LengthMetres::class,
            Gs1ApplicationIdentifier::NetWeightPounds->value => ApplicationIdentifier\NetWeightPounds::class,
            Gs1ApplicationIdentifier::GrossWeightKg->value => ApplicationIdentifier\GrossWeightKg::class,
            Gs1ApplicationIdentifier::LogisticLengthMetres->value => ApplicationIdentifier\LogisticLengthMetres::class,
            Gs1ApplicationIdentifier::LogisticWidthMetres->value => ApplicationIdentifier\LogisticWidthMetres::class,
            Gs1ApplicationIdentifier::LogisticDepthMetres->value => ApplicationIdentifier\LogisticDepthMetres::class,
            Gs1ApplicationIdentifier::LogisticAreaSquareMetres->value => ApplicationIdentifier\LogisticAreaSquareMetres::class,
            Gs1ApplicationIdentifier::LogisticVolumeLitres->value => ApplicationIdentifier\LogisticVolumeLitres::class,
            Gs1ApplicationIdentifier::LogisticVolumeCubicMetres->value => ApplicationIdentifier\LogisticVolumeCubicMetres::class,
            Gs1ApplicationIdentifier::KilogramsPerSquareMetre->value => ApplicationIdentifier\KilogramsPerSquareMetre::class,
            Gs1ApplicationIdentifier::GrossWeightPounds->value => ApplicationIdentifier\GrossWeightPounds::class,
            Gs1ApplicationIdentifier::LogisticLengthInches->value => ApplicationIdentifier\LogisticLengthInches::class,
            Gs1ApplicationIdentifier::LogisticLengthFeet->value => ApplicationIdentifier\LogisticLengthFeet::class,
            Gs1ApplicationIdentifier::LogisticLengthYards->value => ApplicationIdentifier\LogisticLengthYards::class,
            Gs1ApplicationIdentifier::LogisticWidthInches->value => ApplicationIdentifier\LogisticWidthInches::class,
            Gs1ApplicationIdentifier::LogisticWidthFeet->value => ApplicationIdentifier\LogisticWidthFeet::class,
            Gs1ApplicationIdentifier::LogisticWidthYards->value => ApplicationIdentifier\LogisticWidthYards::class,
            Gs1ApplicationIdentifier::LogisticDepthInches->value => ApplicationIdentifier\LogisticDepthInches::class,
            Gs1ApplicationIdentifier::LogisticDepthFeet->value => ApplicationIdentifier\LogisticDepthFeet::class,
            Gs1ApplicationIdentifier::LogisticDepthYards->value => ApplicationIdentifier\LogisticDepthYards::class,
            Gs1ApplicationIdentifier::AreaSquareInches->value => ApplicationIdentifier\AreaSquareInches::class,
            Gs1ApplicationIdentifier::AreaSquareFeet->value => ApplicationIdentifier\AreaSquareFeet::class,
            Gs1ApplicationIdentifier::AreaSquareYards->value => ApplicationIdentifier\AreaSquareYards::class,
            Gs1ApplicationIdentifier::LogisticAreaSquareInches->value => ApplicationIdentifier\LogisticAreaSquareInches::class,
            Gs1ApplicationIdentifier::LogisticAreaSquareFeet->value => ApplicationIdentifier\LogisticAreaSquareFeet::class,
            Gs1ApplicationIdentifier::LogisticAreaSquareYards->value => ApplicationIdentifier\LogisticAreaSquareYards::class,
            Gs1ApplicationIdentifier::NetWeightTroyOunces->value => ApplicationIdentifier\NetWeightTroyOunces::class,
            Gs1ApplicationIdentifier::NetWeightOunces->value => ApplicationIdentifier\NetWeightOunces::class,
            Gs1ApplicationIdentifier::NetVolumeQuarts->value => ApplicationIdentifier\NetVolumeQuarts::class,
            Gs1ApplicationIdentifier::NetVolumeGallons->value => ApplicationIdentifier\NetVolumeGallons::class,
            Gs1ApplicationIdentifier::LogisticVolumeQuarts->value => ApplicationIdentifier\LogisticVolumeQuarts::class,
            Gs1ApplicationIdentifier::LogisticVolumeGallons->value => ApplicationIdentifier\LogisticVolumeGallons::class,
            Gs1ApplicationIdentifier::NetVolumeCubicInches->value => ApplicationIdentifier\NetVolumeCubicInches::class,
            Gs1ApplicationIdentifier::NetVolumeCubicFeet->value => ApplicationIdentifier\NetVolumeCubicFeet::class,
            Gs1ApplicationIdentifier::NetVolumeCubicYards->value => ApplicationIdentifier\NetVolumeCubicYards::class,
            Gs1ApplicationIdentifier::LogisticVolumeCubicInches->value => ApplicationIdentifier\LogisticVolumeCubicInches::class,
            Gs1ApplicationIdentifier::LogisticVolumeCubicFeet->value => ApplicationIdentifier\LogisticVolumeCubicFeet::class,
            Gs1ApplicationIdentifier::LogisticVolumeCubicYards->value => ApplicationIdentifier\LogisticVolumeCubicYards::class,

            Gs1ApplicationIdentifier::OrderNumber->value => ApplicationIdentifier\OrderNumber::class,
            Gs1ApplicationIdentifier::Gsin->value => ApplicationIdentifier\Gsin::class,
            Gs1ApplicationIdentifier::RoutingCode->value => ApplicationIdentifier\RoutingCode::class,

            Gs1ApplicationIdentifier::ShipToGln->value => ApplicationIdentifier\ShipToGln::class,
            Gs1ApplicationIdentifier::BillToGln->value => ApplicationIdentifier\BillToGln::class,
            Gs1ApplicationIdentifier::PurchasedFromGln->value => ApplicationIdentifier\PurchasedFromGln::class,
            Gs1ApplicationIdentifier::ShipForGln->value => ApplicationIdentifier\ShipForGln::class,
            Gs1ApplicationIdentifier::PhysicalLocationGln->value => ApplicationIdentifier\PhysicalLocationGln::class,
            Gs1ApplicationIdentifier::InvoicingPartyGln->value => ApplicationIdentifier\InvoicingPartyGln::class,
            Gs1ApplicationIdentifier::ProductionOrServiceGln->value => ApplicationIdentifier\ProductionOrServiceGln::class,
            Gs1ApplicationIdentifier::PartyGln->value => ApplicationIdentifier\PartyGln::class,

            Gs1ApplicationIdentifier::CountryOfOrigin->value => ApplicationIdentifier\CountryOfOrigin::class,
            Gs1ApplicationIdentifier::CountryOfInitialProcessing->value => ApplicationIdentifier\CountryOfInitialProcessing::class,
            Gs1ApplicationIdentifier::CountryOfProcessing->value => ApplicationIdentifier\CountryOfProcessing::class,
            Gs1ApplicationIdentifier::CountryOfDisassembly->value => ApplicationIdentifier\CountryOfDisassembly::class,
            Gs1ApplicationIdentifier::CountryCoveringFullProcessChain->value => ApplicationIdentifier\CountryCoveringFullProcessChain::class,
            Gs1ApplicationIdentifier::CountrySubdivisionOfOrigin->value => ApplicationIdentifier\CountrySubdivisionOfOrigin::class,
        ];
    }
}

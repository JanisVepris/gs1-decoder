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
            Gs1ApplicationIdentifier::ThirdPartyGtinExtension->value => ApplicationIdentifier\ThirdPartyGtinExtension::class,
            Gs1ApplicationIdentifier::AdditionalProductIdentification->value => ApplicationIdentifier\AdditionalProductIdentification::class,
            Gs1ApplicationIdentifier::CustomerPartNumber->value => ApplicationIdentifier\CustomerPartNumber::class,
            Gs1ApplicationIdentifier::MadeToOrderVariationNumber->value => ApplicationIdentifier\MadeToOrderVariationNumber::class,
            Gs1ApplicationIdentifier::PackagingComponentNumber->value => ApplicationIdentifier\PackagingComponentNumber::class,
            Gs1ApplicationIdentifier::SecondarySerialNumber->value => ApplicationIdentifier\SecondarySerialNumber::class,
            Gs1ApplicationIdentifier::ReferenceToSourceEntity->value => ApplicationIdentifier\ReferenceToSourceEntity::class,
            Gs1ApplicationIdentifier::Gdti->value => ApplicationIdentifier\Gdti::class,
            Gs1ApplicationIdentifier::GlnExtensionComponent->value => ApplicationIdentifier\GlnExtensionComponent::class,
            Gs1ApplicationIdentifier::Gcn->value => ApplicationIdentifier\Gcn::class,
            Gs1ApplicationIdentifier::VariableCountOfItems->value => ApplicationIdentifier\VariableCountOfItems::class,

            Gs1ApplicationIdentifier::NetWeightKg->value => ApplicationIdentifier\NetWeightKg::class,
            Gs1ApplicationIdentifier::LengthMetres->value => ApplicationIdentifier\LengthMetres::class,
            Gs1ApplicationIdentifier::WidthMetres->value => ApplicationIdentifier\WidthMetres::class,
            Gs1ApplicationIdentifier::DepthMetres->value => ApplicationIdentifier\DepthMetres::class,
            Gs1ApplicationIdentifier::AreaSquareMetres->value => ApplicationIdentifier\AreaSquareMetres::class,
            Gs1ApplicationIdentifier::NetVolumeLitres->value => ApplicationIdentifier\NetVolumeLitres::class,
            Gs1ApplicationIdentifier::NetVolumeCubicMetres->value => ApplicationIdentifier\NetVolumeCubicMetres::class,
            Gs1ApplicationIdentifier::NetWeightPounds->value => ApplicationIdentifier\NetWeightPounds::class,
            Gs1ApplicationIdentifier::LengthInches->value => ApplicationIdentifier\LengthInches::class,
            Gs1ApplicationIdentifier::LengthFeet->value => ApplicationIdentifier\LengthFeet::class,
            Gs1ApplicationIdentifier::LengthYards->value => ApplicationIdentifier\LengthYards::class,
            Gs1ApplicationIdentifier::WidthInches->value => ApplicationIdentifier\WidthInches::class,
            Gs1ApplicationIdentifier::WidthFeet->value => ApplicationIdentifier\WidthFeet::class,
            Gs1ApplicationIdentifier::WidthYards->value => ApplicationIdentifier\WidthYards::class,
            Gs1ApplicationIdentifier::DepthInches->value => ApplicationIdentifier\DepthInches::class,
            Gs1ApplicationIdentifier::DepthFeet->value => ApplicationIdentifier\DepthFeet::class,
            Gs1ApplicationIdentifier::DepthYards->value => ApplicationIdentifier\DepthYards::class,
            Gs1ApplicationIdentifier::LogisticsWeightKg->value => ApplicationIdentifier\LogisticsWeightKg::class,
            Gs1ApplicationIdentifier::LogisticsLengthMetres->value => ApplicationIdentifier\LogisticsLengthMetres::class,
            Gs1ApplicationIdentifier::LogisticsWidthMetres->value => ApplicationIdentifier\LogisticsWidthMetres::class,
            Gs1ApplicationIdentifier::LogisticsDepthMetres->value => ApplicationIdentifier\LogisticsDepthMetres::class,
            Gs1ApplicationIdentifier::LogisticsAreaSquareMetres->value => ApplicationIdentifier\LogisticsAreaSquareMetres::class,
            Gs1ApplicationIdentifier::LogisticsVolumeLitres->value => ApplicationIdentifier\LogisticsVolumeLitres::class,
            Gs1ApplicationIdentifier::LogisticsVolumeCubicMetres->value => ApplicationIdentifier\LogisticsVolumeCubicMetres::class,
            Gs1ApplicationIdentifier::LogisticsKilogramsPerSquareMetre->value => ApplicationIdentifier\LogisticsKilogramsPerSquareMetre::class,
            Gs1ApplicationIdentifier::LogisticsWeightPounds->value => ApplicationIdentifier\LogisticsWeightPounds::class,
            Gs1ApplicationIdentifier::LogisticsLengthInches->value => ApplicationIdentifier\LogisticsLengthInches::class,
            Gs1ApplicationIdentifier::LogisticsLengthFeet->value => ApplicationIdentifier\LogisticsLengthFeet::class,
            Gs1ApplicationIdentifier::LogisticsLengthYards->value => ApplicationIdentifier\LogisticsLengthYards::class,
            Gs1ApplicationIdentifier::LogisticsWidthInches->value => ApplicationIdentifier\LogisticsWidthInches::class,
            Gs1ApplicationIdentifier::LogisticsWidthFeet->value => ApplicationIdentifier\LogisticsWidthFeet::class,
            Gs1ApplicationIdentifier::LogisticsWidthYards->value => ApplicationIdentifier\LogisticsWidthYards::class,
            Gs1ApplicationIdentifier::LogisticsDepthInches->value => ApplicationIdentifier\LogisticsDepthInches::class,
            Gs1ApplicationIdentifier::LogisticsDepthFeet->value => ApplicationIdentifier\LogisticsDepthFeet::class,
            Gs1ApplicationIdentifier::LogisticsDepthYards->value => ApplicationIdentifier\LogisticsDepthYards::class,
            Gs1ApplicationIdentifier::AreaSquareInches->value => ApplicationIdentifier\AreaSquareInches::class,
            Gs1ApplicationIdentifier::AreaSquareFeet->value => ApplicationIdentifier\AreaSquareFeet::class,
            Gs1ApplicationIdentifier::AreaSquareYards->value => ApplicationIdentifier\AreaSquareYards::class,
            Gs1ApplicationIdentifier::LogisticsAreaSquareInches->value => ApplicationIdentifier\LogisticsAreaSquareInches::class,
            Gs1ApplicationIdentifier::LogisticsAreaSquareFeet->value => ApplicationIdentifier\LogisticsAreaSquareFeet::class,
            Gs1ApplicationIdentifier::LogisticsAreaSquareYards->value => ApplicationIdentifier\LogisticsAreaSquareYards::class,
            Gs1ApplicationIdentifier::NetWeightTroyOunces->value => ApplicationIdentifier\NetWeightTroyOunces::class,
            Gs1ApplicationIdentifier::NetWeightOunces->value => ApplicationIdentifier\NetWeightOunces::class,
            Gs1ApplicationIdentifier::NetVolumeQuarts->value => ApplicationIdentifier\NetVolumeQuarts::class,
            Gs1ApplicationIdentifier::NetVolumeGallons->value => ApplicationIdentifier\NetVolumeGallons::class,
            Gs1ApplicationIdentifier::LogisticsVolumeQuarts->value => ApplicationIdentifier\LogisticsVolumeQuarts::class,
            Gs1ApplicationIdentifier::LogisticsVolumeGallons->value => ApplicationIdentifier\LogisticsVolumeGallons::class,
            Gs1ApplicationIdentifier::NetVolumeCubicInches->value => ApplicationIdentifier\NetVolumeCubicInches::class,
            Gs1ApplicationIdentifier::NetVolumeCubicFeet->value => ApplicationIdentifier\NetVolumeCubicFeet::class,
            Gs1ApplicationIdentifier::NetVolumeCubicYards->value => ApplicationIdentifier\NetVolumeCubicYards::class,
            Gs1ApplicationIdentifier::LogisticsVolumeCubicInches->value => ApplicationIdentifier\LogisticsVolumeCubicInches::class,
            Gs1ApplicationIdentifier::LogisticsVolumeCubicFeet->value => ApplicationIdentifier\LogisticsVolumeCubicFeet::class,
            Gs1ApplicationIdentifier::LogisticsVolumeCubicYards->value => ApplicationIdentifier\LogisticsVolumeCubicYards::class,
            Gs1ApplicationIdentifier::CountOfTradeItems->value => ApplicationIdentifier\CountOfTradeItems::class,
            Gs1ApplicationIdentifier::AmountPayableLocalCurrency->value => ApplicationIdentifier\AmountPayableLocalCurrency::class,
            Gs1ApplicationIdentifier::AmountPayableWithIsoCurrency->value => ApplicationIdentifier\AmountPayableWithIsoCurrency::class,
            Gs1ApplicationIdentifier::AmountPayableSingleMonetaryArea->value => ApplicationIdentifier\AmountPayableSingleMonetaryArea::class,
            Gs1ApplicationIdentifier::AmountPayableWithIsoCurrencySingleMonetaryArea->value => ApplicationIdentifier\AmountPayableWithIsoCurrencySingleMonetaryArea::class,
            Gs1ApplicationIdentifier::CouponPercentageDiscount->value => ApplicationIdentifier\CouponPercentageDiscount::class,
            Gs1ApplicationIdentifier::AmountPayablePerUnitOfMeasure->value => ApplicationIdentifier\AmountPayablePerUnitOfMeasure::class,

            Gs1ApplicationIdentifier::OrderNumber->value => ApplicationIdentifier\OrderNumber::class,
            Gs1ApplicationIdentifier::Ginc->value => ApplicationIdentifier\Ginc::class,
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
            Gs1ApplicationIdentifier::ShipToPostalCode->value => ApplicationIdentifier\ShipToPostalCode::class,

            Gs1ApplicationIdentifier::CountryOfOrigin->value => ApplicationIdentifier\CountryOfOrigin::class,
            Gs1ApplicationIdentifier::CountryOfInitialProcessing->value => ApplicationIdentifier\CountryOfInitialProcessing::class,
            Gs1ApplicationIdentifier::CountryOfProcessing->value => ApplicationIdentifier\CountryOfProcessing::class,
            Gs1ApplicationIdentifier::CountryOfDisassembly->value => ApplicationIdentifier\CountryOfDisassembly::class,
            Gs1ApplicationIdentifier::CountryCoveringFullProcessChain->value => ApplicationIdentifier\CountryCoveringFullProcessChain::class,
            Gs1ApplicationIdentifier::CountrySubdivisionOfOrigin->value => ApplicationIdentifier\CountrySubdivisionOfOrigin::class,
            Gs1ApplicationIdentifier::ShipToCompanyName->value => ApplicationIdentifier\ShipToCompanyName::class,
            Gs1ApplicationIdentifier::ShipToContact->value => ApplicationIdentifier\ShipToContact::class,
            Gs1ApplicationIdentifier::ShipToAddressLine1->value => ApplicationIdentifier\ShipToAddressLine1::class,
            Gs1ApplicationIdentifier::ShipToAddressLine2->value => ApplicationIdentifier\ShipToAddressLine2::class,
        ];
    }
}

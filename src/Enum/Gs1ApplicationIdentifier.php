<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Enum;

enum Gs1ApplicationIdentifier: string
{
    case Sscc = '00';
    case Gtin = '01';
    case GtinTradeItems = '02';
    case GtinMadeToOrder = '03';
    case BatchOrLotNumber = '10';

    case ProductionDate = '11';
    case DueDate = '12';
    case PackagingDate = '13';
    case BestBeforeDate = '15';
    case SellByDate = '16';
    case ExpirationDate = '17';

    case InternalProductVariant = '20';
    case SerialNumber = '21';
    case ConsumerProductVariant = '22';
    case ThirdPartyGtinExtension = '235';
    case AdditionalProductIdentification = '240';
    case CustomerPartNumber = '241';
    case MadeToOrderVariationNumber = '242';
    case PackagingComponentNumber = '243';
    case SecondarySerialNumber = '250';
    case ReferenceToSourceEntity = '251';
    case Gdti = '253';
    case GlnExtensionComponent = '254';
    case Gcn = '255';
    case VariableCountOfItems = '30';

    case NetWeightKg = '310';
    case LengthMetres = '311';
    case WidthMetres = '312';
    case DepthMetres = '313';
    case AreaSquareMetres = '314';
    case NetVolumeLitres = '315';
    case NetVolumeCubicMetres = '316';
    case NetWeightPounds = '320';
    case LengthInches = '321';
    case LengthFeet = '322';
    case LengthYards = '323';
    case WidthInches = '324';
    case WidthFeet = '325';
    case WidthYards = '326';
    case DepthInches = '327';
    case DepthFeet = '328';
    case DepthYards = '329';
    case LogisticsWeightKg = '330';
    case LogisticsLengthMetres = '331';
    case LogisticsWidthMetres = '332';
    case LogisticsDepthMetres = '333';
    case LogisticsAreaSquareMetres = '334';
    case LogisticsVolumeLitres = '335';
    case LogisticsVolumeCubicMetres = '336';
    case LogisticsKilogramsPerSquareMetre = '337';
    case LogisticsWeightPounds = '340';
    case LogisticsLengthInches = '341';
    case LogisticsLengthFeet = '342';
    case LogisticsLengthYards = '343';
    case LogisticsWidthInches = '344';
    case LogisticsWidthFeet = '345';
    case LogisticsWidthYards = '346';
    case LogisticsDepthInches = '347';
    case LogisticsDepthFeet = '348';
    case LogisticsDepthYards = '349';
    case AreaSquareInches = '350';
    case AreaSquareFeet = '351';
    case AreaSquareYards = '352';
    case LogisticsAreaSquareInches = '353';
    case LogisticsAreaSquareFeet = '354';
    case LogisticsAreaSquareYards = '355';
    case NetWeightTroyOunces = '356';
    case NetWeightOunces = '357';
    case NetVolumeQuarts = '360';
    case NetVolumeGallons = '361';
    case LogisticsVolumeQuarts = '362';
    case LogisticsVolumeGallons = '363';
    case NetVolumeCubicInches = '364';
    case NetVolumeCubicFeet = '365';
    case NetVolumeCubicYards = '366';
    case LogisticsVolumeCubicInches = '367';
    case LogisticsVolumeCubicFeet = '368';
    case LogisticsVolumeCubicYards = '369';
    case CountOfTradeItems = '37';
    case AmountPayableLocalCurrency = '390';
    case AmountPayableWithIsoCurrency = '391';
    case AmountPayableSingleMonetaryArea = '392';
    case AmountPayableWithIsoCurrencySingleMonetaryArea = '393';
    case CouponPercentageDiscount = '394';
    case AmountPayablePerUnitOfMeasure = '395';

    case OrderNumber = '400';
    case Ginc = '401';
    case Gsin = '402';
    case RoutingCode = '403';

    case ShipToGln = '410';
    case BillToGln = '411';
    case PurchasedFromGln = '412';
    case ShipForGln = '413';
    case PhysicalLocationGln = '414';
    case InvoicingPartyGln = '415';
    case ProductionOrServiceGln = '416';
    case PartyGln = '417';
    case ShipToPostalCode = '420';

    case CountryOfOrigin = '422';
    case CountryOfInitialProcessing = '423';
    case CountryOfProcessing = '424';
    case CountryOfDisassembly = '425';
    case CountryCoveringFullProcessChain = '426';
    case CountrySubdivisionOfOrigin = '427';
    case ShipToCompanyName = '4300';
    case ShipToContact = '4301';
    case ShipToAddressLine1 = '4302';
    case ShipToAddressLine2 = '4303';
    case ShipToSuburb = '4304';
    case ShipToLocality = '4305';
    case ShipToRegion = '4306';
    case ShipToCountryCode = '4307';
    case ShipToTelephoneNumber = '4308';
    case ShipToGeoLocation = '4309';
    case ReturnToCompanyName = '4310';
    case ReturnToContact = '4311';
    case ReturnToAddressLine1 = '4312';
    case ReturnToAddressLine2 = '4313';
    case ReturnToSuburb = '4314';
    case ReturnToLocality = '4315';
    case ReturnToRegion = '4316';
    case ReturnToCountryCode = '4317';
    case ReturnToPostalCode = '4318';
    case ReturnToTelephoneNumber = '4319';
}

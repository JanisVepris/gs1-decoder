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

    case NetWeightKg = '310';
    case LengthMetres = '311';
    case NetWeightPounds = '320';
    case GrossWeightKg = '330';
    case LogisticLengthMetres = '331';
    case LogisticWidthMetres = '332';
    case LogisticDepthMetres = '333';
    case LogisticAreaSquareMetres = '334';
    case LogisticVolumeLitres = '335';
    case LogisticVolumeCubicMetres = '336';
    case KilogramsPerSquareMetre = '337';
    case GrossWeightPounds = '340';
    case LogisticLengthInches = '341';
    case LogisticLengthFeet = '342';
    case LogisticLengthYards = '343';
    case LogisticWidthInches = '344';
    case LogisticWidthFeet = '345';
    case LogisticWidthYards = '346';
    case LogisticDepthInches = '347';
    case LogisticDepthFeet = '348';
    case LogisticDepthYards = '349';
    case AreaSquareInches = '350';
    case AreaSquareFeet = '351';
    case AreaSquareYards = '352';
    case LogisticAreaSquareInches = '353';
    case LogisticAreaSquareFeet = '354';
    case LogisticAreaSquareYards = '355';
    case NetWeightTroyOunces = '356';
    case NetWeightOunces = '357';
    case NetVolumeQuarts = '360';
    case NetVolumeGallons = '361';
    case LogisticVolumeQuarts = '362';
    case LogisticVolumeGallons = '363';
    case NetVolumeCubicInches = '364';
    case NetVolumeCubicFeet = '365';
    case NetVolumeCubicYards = '366';
    case LogisticVolumeCubicInches = '367';
    case LogisticVolumeCubicFeet = '368';
    case LogisticVolumeCubicYards = '369';

    case OrderNumber = '400';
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

    case CountryOfOrigin = '422';
    case CountryOfInitialProcessing = '423';
    case CountryOfProcessing = '424';
    case CountryOfDisassembly = '425';
    case CountryCoveringFullProcessChain = '426';
    case CountrySubdivisionOfOrigin = '427';
}

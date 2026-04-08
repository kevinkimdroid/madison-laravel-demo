<?php

namespace App\Data;

/**
 * Minimal payload shape for POST …/quotations/updateFinalQuote (camelCase per OpenAPI).
 */
final class UpdateFinalQuoteDefaultPayload
{
    public static function template(): array
    {
        return [
            'quoteCode' => 0,
            'quoteDeclaration' => '',
            'quoteGoForMedicals' => '',
            'quoteSourceFunds' => '',
            'client' => self::blankClient(),
            'ownerClient' => self::blankClient(),
            'beneficiaries' => [],
            'ailments' => [],
            'familyMember' => [],
            'clientPhotos' => [],
        ];
    }

    public static function templateJsonPretty(): string
    {
        return (string) json_encode(
            self::template(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    private static function blankEntity(): array
    {
        return [
            'entityCode' => 0,
            'entityLevel' => '',
            'entityTitle' => '',
            'entitySurname' => '',
            'entityOtherNames' => '',
            'entityCorporationName' => '',
            'entityGender' => '',
            'entityEmail' => '',
            'entityDateOfBirth' => null,
            'entityPrimaryTelephone' => '',
            'entitySecondaryTelephone' => '',
            'entityMaritalStatus' => '',
            'entityOccupation' => '',
            'entityIndustry' => '',
            'entityEmployer' => '',
            'entityPhysicalAddress' => '',
            'entityPostalAddress' => '',
            'entityIDNumber' => '',
            'entityPIN' => '',
            'entityCountry' => '',
            'entityNationality' => '',
            'entityHoldingCoClientCode' => '',
            'entityClientCode' => 0,
            'entityAgentCode' => 0,
            'entityStatus' => '',
            'entityDateCreated' => null,
            'entityCreatedBy' => '',
            'entityDateInactivated' => null,
            'entityInactivatedBy' => '',
        ];
    }

    private static function blankClient(): array
    {
        return [
            'clientCode' => 0,
            'clientTitle' => '',
            'clientName' => '',
            'clientOtherNames' => '',
            'clientGender' => '',
            'clientEmail' => '',
            'clientDateOfBirth' => null,
            'clientTelephone' => '',
            'clientMaritalStatus' => '',
            'clientOccupation' => '',
            'clientEmployer' => '',
            'clientPhysicalAddress' => '',
            'clientPIN' => '',
            'clientIDImage' => '',
            'clientGoodHealth' => '',
            'clientMedCondition' => '',
            'clientHeight' => '',
            'clientWeight' => '',
            'clientMedCheckup' => '',
            'clientType' => '',
            'clientIdNumber' => '',
            'clientNationality' => '',
            'clientTqClientCode' => 0,
            'clientGoodHealthComments' => '',
            'clientMedConditionComments' => '',
            'clientMedCheckupComments' => '',
            'clientAdditionalComments' => '',
            'clientEntity' => self::blankEntity(),
            'clientStage' => '',
            'clientPasswordReset' => '',
            'clientPasswordResetCode' => 0,
            'clientPasswordResetDate' => null,
            'clientThirdPartySystem' => '',
            'clientTqMemberCode' => 0,
        ];
    }
}

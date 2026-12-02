<?php

namespace App\Geography\Service;

use App\Geography\Entity\Country;

class CountryFlagProvider
{
    private const FLAG_DIRECTORY = '/images/flags/';

    public function getFlagPath(Country $country): ?string
    {
        $isoCode = $country->getIsoCode2();

        if ($isoCode === null || $isoCode === '') {
            return null;
        }

        return self::FLAG_DIRECTORY . strtolower($isoCode) . '.svg';
    }

    public function getFlagPathByIsoCode(string $isoCode): string
    {
        return self::FLAG_DIRECTORY . strtolower(trim($isoCode)) . '.svg';
    }
}

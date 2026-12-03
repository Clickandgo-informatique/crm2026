<?php

namespace App\Geography\Service;

use App\Geography\Entity\Country;

class CountryFlagProvider
{
    private const FLAG_DIRECTORY = '/images/flags/';

    public function __construct(
        private readonly string $projectDir
    ) {
    }

    public function getFlagPath(Country $country): ?string
    {
        $isoCode = $country->getIsoCode2();

        if ($isoCode === null || $isoCode === '') {
            return null;
        }

        return $this->getFlagPathByIsoCode($isoCode);
    }

    public function getFlagPathByIsoCode(string $isoCode): ?string
    {
        $isoCode = strtolower(trim($isoCode));

        if ($isoCode === '') {
            return null;
        }

        $flagPath = self::FLAG_DIRECTORY . $isoCode . '.svg';
        $absolutePath = $this->projectDir . '/public' . $flagPath;

        return is_file($absolutePath) ? $flagPath : null;
    }
}

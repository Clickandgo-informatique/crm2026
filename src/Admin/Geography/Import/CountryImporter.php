<?php

namespace App\Admin\Geography\Import;

use App\Admin\Geography\Entity\Country;
use App\Admin\Geography\Repository\CountryRepository;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

final class CountryImporter
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CountryRepository $countryRepository,
        private readonly string $projectDir,
    ) {
    }

    public function import(string $filePath): int
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new RuntimeException(sprintf(
                'Le fichier JSON est introuvable ou illisible : %s',
                $filePath
            ));
        }

        $content = file_get_contents($filePath);

        if ($content === false) {
            throw new RuntimeException(sprintf(
                'Impossible de lire le fichier JSON : %s',
                $filePath
            ));
        }

        try {
            $countries = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new RuntimeException(
                'Le fichier JSON des pays contient des données invalides.',
                previous: $exception
            );
        }

        if (!is_array($countries)) {
            throw new RuntimeException(
                'Le contenu du fichier JSON doit être un tableau de pays.'
            );
        }

        $imported = 0;
        $sortOrder = 1;

        foreach ($countries as $countryData) {
            if (!is_array($countryData)) {
                continue;
            }

            $isoCode2 = strtoupper(trim((string) ($countryData['cca2'] ?? '')));
            $isoCode3 = strtoupper(trim((string) ($countryData['cca3'] ?? '')));

            if (
                !preg_match('/^[A-Z]{2}$/', $isoCode2)
                || !preg_match('/^[A-Z]{3}$/', $isoCode3)
            ) {
                continue;
            }

            $numericCode = isset($countryData['ccn3'])
                ? str_pad((string) $countryData['ccn3'], 3, '0', STR_PAD_LEFT)
                : null;

            $name = $countryData['translations']['fra']['common']
                ?? $countryData['name']['common']
                ?? null;

            if (!is_string($name) || trim($name) === '') {
                continue;
            }

            $nativeName = $this->extractNativeName(
                $countryData['name']['nativeName'] ?? [],
                $countryData['languages'] ?? []
            );

            $flag = $this->loadFlag($isoCode2);

            $country = $this->countryRepository->findOneBy([
                'isoCode2' => $isoCode2,
            ]);

            if (!$country instanceof Country) {
                $country = new Country();
                $this->entityManager->persist($country);
            }

            $country
                ->setIsoCode2($isoCode2)
                ->setIsoCode3($isoCode3)
                ->setNumericCode($numericCode)
                ->setName(trim($name))
                ->setNativeName($nativeName)
                ->setFlag($flag)
                ->setEnabled(true)
                ->setSortOrder($sortOrder);

            $sortOrder++;
            $imported++;
        }

        $this->entityManager->flush();

        return $imported;
    }

    private function loadFlag(string $isoCode2): string
    {
        $flagPath = sprintf(
            '%s/public/images/flags/%s.svg',
            $this->projectDir,
            strtolower($isoCode2)
        );

        if (!is_file($flagPath) || !is_readable($flagPath)) {
            throw new RuntimeException(sprintf(
                'Le fichier SVG du pays %s est introuvable ou illisible : %s',
                $isoCode2,
                $flagPath
            ));
        }

        $svg = file_get_contents($flagPath);

        if ($svg === false || trim($svg) === '') {
            throw new RuntimeException(sprintf(
                'Le fichier SVG du pays %s est vide ou illisible.',
                $isoCode2
            ));
        }

        return $svg;
    }

    private function extractNativeName(
        array $nativeNames,
        array $languages
    ): ?string {
        foreach (array_keys($languages) as $languageCode) {
            $nativeName = $nativeNames[$languageCode]['common'] ?? null;

            if (is_string($nativeName) && trim($nativeName) !== '') {
                return trim($nativeName);
            }
        }

        foreach ($nativeNames as $nativeNameData) {
            $nativeName = $nativeNameData['common'] ?? null;

            if (is_string($nativeName) && trim($nativeName) !== '') {
                return trim($nativeName);
            }
        }

        return null;
    }
}

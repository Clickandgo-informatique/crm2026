<?php

namespace App\Geography\Import;

use App\Geography\Entity\Country;
use App\Geography\Repository\CountryRepository;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

class CountryImporter
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CountryRepository $countryRepository
    ) {
    }

    public function import(string $filePath): int
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new RuntimeException(sprintf(
                'Le fichier de pays est introuvable ou inaccessible : %s',
                $filePath
            ));
        }

        $content = file_get_contents($filePath);

        if ($content === false) {
            throw new RuntimeException('Impossible de lire le fichier des pays.');
        }

        try {
            $countries = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new RuntimeException(
                'Le fichier des pays contient un JSON invalide.',
                previous: $exception
            );
        }

        if (!is_array($countries)) {
            throw new RuntimeException('Le format du fichier des pays est invalide.');
        }

        $imported = 0;
        $sortOrder = 0;

        foreach ($countries as $data) {
            if (!is_array($data)) {
                continue;
            }

            $isoCode2 = strtoupper(trim((string) ($data['cca2'] ?? '')));
            $isoCode3 = strtoupper(trim((string) ($data['cca3'] ?? '')));
            $numericCode = trim((string) ($data['ccn3'] ?? ''));

            if (
                $isoCode2 === ''
                || $isoCode3 === ''
                || $numericCode === ''
                || !isset($data['name']['common'])
            ) {
                continue;
            }

            $name = $data['translations']['fra']['common']
                ?? $data['name']['common'];

            $nativeName = $this->extractNativeName(
                $data['name']['nativeName'] ?? []
            );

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
                ->setName($name)
                ->setNativeName($nativeName)
                ->setSortOrder($sortOrder++)
                ->setEnabled(true);

            $imported++;
        }

        $this->entityManager->flush();

        return $imported;
    }

    private function extractNativeName(array $nativeNames): ?string
    {
        foreach ($nativeNames as $nativeName) {
            if (!empty($nativeName['common'])) {
                return $nativeName['common'];
            }
        }

        return null;
    }
}

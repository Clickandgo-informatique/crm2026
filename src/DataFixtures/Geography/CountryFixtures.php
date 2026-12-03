<?php

namespace App\DataFixtures\Geography;

use App\Geography\Entity\Country;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpKernel\KernelInterface;

class CountryFixtures extends Fixture
{
    public function __construct(
        private readonly KernelInterface $kernel
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $filePath = $this->kernel->getProjectDir() . '/var/data/countries.json';

        if (!is_file($filePath)) {
            throw new \RuntimeException(sprintf(
                'Le fichier des pays est introuvable : %s',
                $filePath
            ));
        }

        $countries = json_decode(
            file_get_contents($filePath),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        usort(
            $countries,
            fn (array $a, array $b) => strcasecmp(
                $a['name']['common'] ?? '',
                $b['name']['common'] ?? ''
            )
        );

        $repository = $manager->getRepository(Country::class);

        foreach ($countries as $index => $data) {
            $isoCode2 = $data['cca2'] ?? null;
            $isoCode3 = $data['cca3'] ?? null;
            $numericCode = $data['ccn3'] ?? null;
            $name = $data['name']['common'] ?? null;

            if (!$isoCode2 || !$isoCode3 || $numericCode === null || !$name) {
                throw new \RuntimeException(sprintf(
                    'Données géographiques incomplètes pour le pays : %s',
                    $name ?? 'inconnu'
                ));
            }

            $country = $repository->findOneBy([
                'isoCode2' => strtoupper($isoCode2),
            ]);

            $isNew = $country === null;

            if ($isNew) {
                $country = new Country();
                $country->setEnabled(true);
                $country->setSortOrder($index + 1);
            }

            $country
                ->setIsoCode2($isoCode2)
                ->setIsoCode3($isoCode3)
                ->setNumericCode($numericCode)
                ->setName($name)
                ->setNativeName($this->getNativeName($data));

            if ($isNew) {
                $manager->persist($country);
            }
        }

        $manager->flush();
    }

    private function getNativeName(array $data): ?string
    {
        $nativeNames = $data['name']['native'] ?? [];

        foreach ($nativeNames as $nativeName) {
            if (!empty($nativeName['common'])) {
                return $nativeName['common'];
            }
        }

        return null;
    }
    public function getGroups(): array
{
    return ['geography'];
}
}

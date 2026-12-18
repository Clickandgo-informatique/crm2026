<?php

namespace App\DataFixtures\Geography;

use App\Admin\Geography\Import\CountryImporter;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpKernel\KernelInterface;

final class CountryFixtures extends Fixture
{
    public function __construct(
        private readonly CountryImporter $countryImporter,
        private readonly KernelInterface $kernel,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $filePath = $this->kernel->getProjectDir() . '/var/data/countries.json';

        $this->countryImporter->import($filePath);
    }

    public function getGroups(): array
    {
        return ['geography'];
    }
}

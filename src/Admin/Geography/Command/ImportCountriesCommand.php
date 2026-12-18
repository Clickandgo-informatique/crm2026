<?php

namespace App\Admin\Geography\Command;

use App\Admin\Geography\Import\CountryImporter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:geography:import-countries',
    description: 'Importe les pays depuis le référentiel ISO 3166-1.'
)]
final class ImportCountriesCommand extends Command
{
    public function __construct(
        private readonly CountryImporter $countryImporter,
        private readonly string $projectDir,
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $filePath = $this->projectDir . '/var/data/countries.json';

        try {
            $imported = $this->countryImporter->import($filePath);
        } catch (\Throwable $exception) {
            $output->writeln(sprintf(
                '<error>Échec de l’importation : %s</error>',
                $exception->getMessage()
            ));

            return Command::FAILURE;
        }

        $output->writeln(sprintf(
            '<info>%d pays importés ou mis à jour.</info>',
            $imported
        ));

        return Command::SUCCESS;
    }
}


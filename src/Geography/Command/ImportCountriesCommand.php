<?php

namespace App\Geography\Command;

use App\Geography\Import\CountryImporter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Throwable;

#[AsCommand(
    name: 'app:geography:import-countries',
    description: 'Importe le référentiel ISO 3166-1 des pays.'
)]
class ImportCountriesCommand extends Command
{
    public function __construct(
        private readonly CountryImporter $countryImporter,
        private readonly string $projectDir
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);

        $filePath = $this->projectDir . '/var/data/countries.json';

        if (!is_file($filePath)) {
            $io->error(sprintf(
                'Le fichier de données est introuvable : %s',
                $filePath
            ));

            return Command::FAILURE;
        }

        $io->title('Import du référentiel des pays');

        try {
            $count = $this->countryImporter->import($filePath);

            $io->success(sprintf(
                '%d pays ont été importés ou mis à jour.',
                $count
            ));

            return Command::SUCCESS;
        } catch (Throwable $exception) {
            $io->error('L’import des pays a échoué : ' . $exception->getMessage());

            return Command::FAILURE;
        }
    }
}

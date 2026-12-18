<?php

namespace App\Controller\Admin;

use App\Admin\Geography\Import\CountryImporter;
use App\Admin\Geography\Repository\CountryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/admin/geography', name: 'admin_geography_')]
final class GeographyController extends AbstractController
{
    #[Route('/countries', name: 'countries', methods: ['GET'])]
    public function countries(CountryRepository $countryRepository): Response
    {
        $countries = $countryRepository->findBy([], [
            'sortOrder' => 'ASC',
            'name' => 'ASC',
        ]);

        return $this->render('admin/geography/countries.html.twig', [
            'countries' => $countries,
        ]);
    }

    #[Route('/countries/import', name: 'import_countries', methods: ['POST'])]
    public function importCountries(
        Request $request,
        CountryImporter $countryImporter,
    ): RedirectResponse {
        if (!$this->isCsrfTokenValid(
            'import_countries',
            $request->request->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $filePath = $this->getParameter('kernel.project_dir')
            . '/var/data/countries.json';

        try {
            $imported = $countryImporter->import($filePath);

            $this->addFlash(
                'success',
                sprintf('%d pays importés ou actualisés.', $imported)
            );
        } catch (\Throwable $exception) {
            $this->addFlash(
                'error',
                sprintf('Échec de l’importation : %s', $exception->getMessage())
            );
        }

        return $this->redirectToRoute('admin_geography_countries');
    }
}

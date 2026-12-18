<?php

namespace App\Controller;

use App\Entity\Checklist;
use App\Entity\User;
use App\Form\ChecklistType;
use App\Repository\KanbanCardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

#[Route(path: '/checklist', name: 'app_checklist_')]
final class ChecklistController extends AbstractController
{
    // #[Route(
    //     path: '/create/{uuid}',
    //     name: 'create',
    //     methods: ['GET', 'POST']
    // )]
    // public function create(
    //     Request $request,
    //     EntityManagerInterface $em,
    //     Uuid $uuid,
    //     KanbanCardRepository $kcRepo
    // ): Response {
    //     // Vérification de l'utilisateur connecté.
    //     $user = $this->getUser();

    //     if (!$user instanceof User) {
    //         throw $this->createAccessDeniedException();
    //     }

    //     // Récupération du Tenant de l'utilisateur.
    //     $tenant = $user->getTenant();

    //     if (!$tenant) {
    //         throw $this->createAccessDeniedException(
    //             'Aucun Tenant associé à cet utilisateur.'
    //         );
    //     }

    //     // Récupération de la carte Kanban.
    //     $card = $kcRepo->findOneBy(['uuid' => $uuid]);

    //     if (!$card) {
    //         throw $this->createNotFoundException(
    //             'Carte Kanban introuvable.'
    //         );
    //     }

    //     // Vérification de la colonne et du tableau.
    //     $column = $card->getColumn();
    //     $board = $column?->getBoard();

    //     if (!$board || $board->getTenant() !== $tenant) {
    //         throw $this->createAccessDeniedException(
    //             'Cette carte ne vous appartient pas.'
    //         );
    //     }

        // Création de la checklist avec son Tenant.
        // $checklist = new Checklist($tenant);

        // // Rattachement de la checklist à la carte.
        // $checklist->setContextType(Checklist::CONTEXT_KANBAN_CARD);
        // $checklist->setContextId($card->getId());

        // Création et traitement du formulaire.
        // $form = $this->createForm(ChecklistType::class, $checklist);
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {
    //         $em->persist($checklist);
    //         $em->flush();

    //         $this->addFlash(
    //             'message',
    //             'La nouvelle checklist a été enregistrée avec succès dans la base.'
    //         );
    //     }

    //     return $this->render('checklist/_checklist_form.html.twig', [
    //         'checklist' => $checklist,
    //         'form' => $form->createView(),
    //         'title' => 'Créer une checklist',
    //     ]);
   // }
}

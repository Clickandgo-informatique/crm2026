<?php

namespace App\Controller;

use App\Entity\KanbanBoard;
use App\Entity\KanbanCard;
use App\Entity\KanbanColumn;
use App\Entity\Tenant;
use App\Entity\User;
use App\Form\KanbanBoardType;
use App\Form\KanbanCardType;
use App\Repository\KanbanBoardRepository;
use App\Repository\KanbanCardRepository;
use App\Repository\KanbanColumnRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class KanbanController extends AbstractController
{
    // Liste des tableaux
    #[Route('/kanban/boards', name: 'kanban_boards', methods: ['GET'])]
    public function boards(
        KanbanBoardRepository $kanbanBoardRepository,
        Security $security
    ): Response {
        $tenant = $this->getCurrentTenant($security);

        $boards = $kanbanBoardRepository->findByTenant($tenant);

        return $this->render('kanban/boards.html.twig', [
            'title' => 'Tableaux Kanban',
            'boards' => $boards,
        ]);
    }

    // Affichage d'un tableau
    #[Route('/kanban/boards/{id}/', name: 'kanban_board_show', methods: ['GET'])]
    public function show(
        KanbanBoard $board,
        Security $security
    ): Response {
        $tenant = $this->getCurrentTenant($security);

        $this->checkBoardAccess($board, $tenant);

        return $this->render('kanban/board_show.html.twig', [
            'title' => $board->getName(),
            'board' => $board,
        ]);
    }

    // Création d'un tableau
    #[Route('/kanban-boards/create-board', name: 'kanban_board_create', methods: ['GET', 'POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        KanbanBoardRepository $kanbanBoardRepository,
        SluggerInterface $slugger,
        Security $security
    ): Response {
        $user = $security->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $tenant = $user->getTenant();

        if (!$tenant) {
            throw $this->createAccessDeniedException(
                'Aucun Tenant n’est associé à cet utilisateur.'
            );
        }

        $board = new KanbanBoard();

        $form = $this->createForm(KanbanBoardType::class, $board);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $board->setTenant($tenant);
            $board->setCreatedBy($user);
            $board->setSlug($slugger->slug($board->getName()));
            $board->setPosition(
                $kanbanBoardRepository->findMaxPosition($tenant) + 1
            );

            $entityManager->persist($board);
            $entityManager->flush();

            $this->addFlash('message', 'Le tableau a été créé avec succès.');

            $boards = $kanbanBoardRepository->findByTenant($tenant);

            return $this->render('kanban/_board_grid.html.twig', [
                'boards' => $boards,
            ]);
        }

        $response = $this->render('kanban/_board_form_modal.html.twig', [
            'form' => $form,
            'title' => 'Création d’un nouveau tableau',
        ]);

        if ($form->isSubmitted()) {
            $response->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $response;
    }

    // Chargement des colonnes et de leurs cartes
    #[Route('/kanban/boards/{id}/columns', name: 'kanban_columns_list', methods: ['GET'])]
    public function columns(
        KanbanBoard $board,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkBoardAccess($board, $tenant);

        $columns = [];

        foreach ($board->getColumns() as $column) {
            $cards = [];

            foreach ($column->getCards() as $card) {
                $cards[] = [
                    'id' => $card->getId(),
                    'uuid' => (string) $card->getUuid(),
                    'title' => $card->getTitle(),
                    'description' => $card->getDescription(),
                    'position' => $card->getPosition(),                 
                ];
            }

            $columns[] = [
                'id' => $column->getId(),
                'uuid' => (string) $column->getUuid(),
                'title' => $column->getTitle(),
                'position' => $column->getPosition(),
                'cards' => $cards,
            ];
        }

        return $this->json([
            'columns' => $columns,
        ]);
    }

    // Création d'une colonne
    #[Route('/kanban/boards/{id}/columns', name: 'kanban_column_create', methods: ['POST'])]
    public function createColumn(
        Request $request,
        KanbanBoard $board,
        KanbanColumnRepository $kanbanColumnRepository,
        EntityManagerInterface $entityManager,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkBoardAccess($board, $tenant);
        $this->checkCsrfToken($request);

        $data = $request->getPayload()->all();
        $title = trim((string) ($data['title'] ?? ''));

        if ($title === '' || mb_strlen($title) > 255) {
            return $this->json([
                'error' => 'Le titre doit contenir entre 1 et 255 caractères.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $column = new KanbanColumn();
        $column->setBoard($board);
        $column->setTitle($title);
        $column->setPosition(
            $kanbanColumnRepository->findMaxPosition($board) + 1
        );

        $entityManager->persist($column);
        $entityManager->flush();

        return $this->json([
            'column' => [
                'id' => $column->getId(),
                'uuid' => (string) $column->getUuid(),
                'title' => $column->getTitle(),
                'position' => $column->getPosition(),
            ],
        ], Response::HTTP_CREATED);
    }

    // Modification d'une colonne
    #[Route('/kanban/columns/{id}', name: 'kanban_column_update', methods: ['PATCH'])]
    public function updateColumn(
        Request $request,
        KanbanColumn $column,
        EntityManagerInterface $entityManager,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkColumnAccess($column, $tenant);
        $this->checkCsrfToken($request);

        $data = $request->getPayload()->all();
        $title = trim((string) ($data['title'] ?? ''));

        if ($title === '' || mb_strlen($title) > 255) {
            return $this->json([
                'error' => 'Le titre doit contenir entre 1 et 255 caractères.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $column->setTitle($title);

        $entityManager->flush();

        return $this->json([
            'message' => 'Colonne modifiée.',
            'title' => $column->getTitle(),
        ]);
    }

    // Suppression d'une colonne
    #[Route('/kanban/columns/{id}', name: 'kanban_column_delete', methods: ['DELETE'])]
    public function deleteColumn(
        Request $request,
        KanbanColumn $column,
        EntityManagerInterface $entityManager,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkColumnAccess($column, $tenant);
        $this->checkCsrfToken($request);

        $entityManager->remove($column);
        $entityManager->flush();

        return $this->json([
            'message' => 'Colonne supprimée.',
        ]);
    }

    // Création d'une carte
    #[Route('/kanban/columns/{id}/cards', name: 'kanban_card_create', methods: ['POST'])]
    public function createCard(
        Request $request,
        KanbanColumn $column,
        KanbanCardRepository $kanbanCardRepository,
        EntityManagerInterface $entityManager,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkColumnAccess($column, $tenant);
        $this->checkCsrfToken($request);

        $data = $request->getPayload()->all();
        $title = trim((string) ($data['title'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));

        if ($title === '' || mb_strlen($title) > 255) {
            return $this->json([
                'error' => 'Le titre doit contenir entre 1 et 255 caractères.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $card = new KanbanCard();
        $card->setColumn($column);
        $card->setTitle($title);
        $card->setDescription($description !== '' ? $description : null);
        $card->setPosition(
            $kanbanCardRepository->findMaxPosition($column) + 1
        );

        $entityManager->persist($card);
        $entityManager->flush();

        return $this->json([
            'card' => [
                'id' => $card->getId(),
                'uuid' => (string) $card->getUuid(),
                'title' => $card->getTitle(),
                'description' => $card->getDescription(),
                'position' => $card->getPosition(),
            ],
        ], Response::HTTP_CREATED);
    }

    // Chargement et modification d'une carte depuis la modale
    #[Route('/kanban/cards/{id}/edit', name: 'kanban_card_edit', methods: ['GET', 'POST'])]
    public function editCard(
        Request $request,
        KanbanCard $card,
        EntityManagerInterface $entityManager,
        Security $security
    ): Response {
        $tenant = $this->getCurrentTenant($security);

        $this->checkCardAccess($card, $tenant);

        $form = $this->createForm(KanbanCardType::class, $card, [
            'action' => $this->generateUrl('kanban_card_edit', [
                'id' => $card->getId(),
            ]),
            'method' => 'POST',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->json([
                'message' => 'Carte modifiée.',
                'card' => [
                    'id' => $card->getId(),
                    'uuid' => (string) $card->getUuid(),
                    'title' => $card->getTitle(),
                    'description' => $card->getDescription(),
                    'position' => $card->getPosition(),
                ],
            ]);
        }

        $response = $this->render('kanban/_card_form_modal.html.twig', [
            'form' => $form,
            'card' => $card,
            'title' => 'Modifier la carte',
        ]);

        if ($form->isSubmitted()) {
            $response->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $response;
    }

    // Modification directe d'une carte
    #[Route('/kanban/cards/{id}', name: 'kanban_card_update', methods: ['PATCH'])]
    public function updateCard(
        Request $request,
        KanbanCard $card,
        EntityManagerInterface $entityManager,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkCardAccess($card, $tenant);
        $this->checkCsrfToken($request);

        $data = $request->getPayload()->all();

        if (array_key_exists('title', $data)) {
            $title = trim((string) $data['title']);

            if ($title === '' || mb_strlen($title) > 255) {
                return $this->json([
                    'error' => 'Le titre doit contenir entre 1 et 255 caractères.',
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $card->setTitle($title);
        }

        if (array_key_exists('description', $data)) {
            $description = trim((string) $data['description']);
            $card->setDescription($description !== '' ? $description : null);
        }

        $entityManager->flush();

        return $this->json([
            'message' => 'Carte modifiée.',
            'title' => $card->getTitle(),
            'description' => $card->getDescription(),
        ]);
    }

    // Suppression d'une carte
    #[Route('/kanban/cards/{id}', name: 'kanban_card_delete', methods: ['DELETE'])]
    public function deleteCard(
        Request $request,
        KanbanCard $card,
        EntityManagerInterface $entityManager,
        Security $security
    ): JsonResponse {
        $tenant = $this->getCurrentTenant($security);

        $this->checkCardAccess($card, $tenant);
        $this->checkCsrfToken($request);

        $entityManager->remove($card);
        $entityManager->flush();

        return $this->json([
            'message' => 'Carte supprimée.',
        ]);
    }

    // Récupération du Tenant connecté
    private function getCurrentTenant(Security $security): Tenant
    {
        $user = $security->getUser();

        if (!$user instanceof User || !$user->getTenant()) {
            throw $this->createAccessDeniedException();
        }

        return $user->getTenant();
    }

    // Vérification de l'appartenance du tableau
    private function checkBoardAccess(
        KanbanBoard $board,
        Tenant $tenant
    ): void {
        if ($board->getTenant()?->getId() !== $tenant->getId()) {
            throw $this->createAccessDeniedException(
                'Vous ne pouvez pas accéder à ce tableau.'
            );
        }
    }

    // Vérification de l'appartenance de la colonne
    private function checkColumnAccess(
        KanbanColumn $column,
        Tenant $tenant
    ): void {
        $board = $column->getBoard();

        if (!$board) {
            throw $this->createAccessDeniedException();
        }

        $this->checkBoardAccess($board, $tenant);
    }

    // Vérification de l'appartenance de la carte
    private function checkCardAccess(
        KanbanCard $card,
        Tenant $tenant
    ): void {
        $column = $card->getColumn();

        if (!$column) {
            throw $this->createAccessDeniedException();
        }

        $this->checkColumnAccess($column, $tenant);
    }

    // Vérification du jeton CSRF
    private function checkCsrfToken(Request $request): void
    {
        if (!$this->isCsrfTokenValid(
            'kanban',
            $request->headers->get('X-CSRF-TOKEN')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton de sécurité invalide.'
            );
        }
    }
}

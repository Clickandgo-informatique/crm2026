<?php

namespace App\Controller;

use App\Entity\CalendarEvent;
use App\Form\CalendarEventType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalendarEventController extends AbstractController
{
    #[Route('/calendar/event/new', name: 'calendar_event_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $event = new CalendarEvent();
        $form = $this->createForm(CalendarEventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            dump('FORM SUBMITTED');
            dump($form->isValid());
            dump($form->getErrors(true));
            dump($event);
        }

        if ($form->isSubmitted() && $form->isValid()) {

            $em->persist($event);
            $em->flush();

            $this->addFlash("alert", "Le nouvel événement a été enregistré avec succès dans la base de données.");

            return $this->redirectToRoute('planning_index');
        }
        return $this->render('components/modal.html.twig', [
            'title' => 'Nouvel événement',
            'titleId' => 'calendar-event-modal-title',
            'content' => $this->renderView('calendar_event/_form.html.twig', [
                'form' => $form->createView(),
            ]),
        ]);
    }
}

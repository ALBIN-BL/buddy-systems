<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event', name: 'app_event')]
    public function index(Request $request, EventRepository $eventRepository): Response
    {
        $dateFilter = $request->query->get('date');
        $events = $eventRepository->findFutureEvents($dateFilter);

        return $this->render('event/index.html.twig', [
            'events' => $events,
            'currentDateFilter' => $dateFilter,
        ]);
    }

    #[Route('/event/{id}', name: 'app_event_show', requirements: ['id' => '\d+'])]
    public function show(int $id, EventRepository $eventRepository): Response
    {
        $event = $eventRepository->findWithDetails($id);
        if (!$event) {
            throw $this->createNotFoundException('L\'événement n\'existe pas');
        }

        return $this->render('event/show.html.twig', ['event' => $event]);
    }

    #[Route('/event/{id}/subscribe', name: 'app_event_subscribe')]
    public function subscribe(Event $event, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        if ($event->getParticipants()->count() >= $event->getMaxNumberRegistration()) {
            $this->addFlash('warning', 'Désolé, l\'événement est complet.');

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }
        $event->addParticipant($user);
        $entityManager->flush();

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[Route('/event/{id}/unsubscribe', name: 'app_event_unsubscribe')]
    public function unsubscribe(Event $event, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        $event->removeParticipant($user);
        $entityManager->flush();

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[Route('/event/{id}/edit', name: 'app_event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() !== $event->getOrganizer()) {
            return $this->redirectToRoute('app_event');
        }
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('event_create/index.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/event/{id}/delete', name: 'app_event_delete', methods: ['POST'])]
    public function delete(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() !== $event->getOrganizer()) {
            throw $this->createAccessDeniedException('Vous n\'avez pas le droit de supprimer cet événement.');
        }

        if ($this->isCsrfTokenValid('delete'.$event->getId(), $request->request->get('_token'))) {
            $entityManager->remove($event);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_event', [], Response::HTTP_SEE_OTHER);
    }
}
